CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TABLE IF NOT EXISTS companies (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(80) UNIQUE NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS memberships (
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    auth_user_id UUID NOT NULL,
    role VARCHAR(40) NOT NULL DEFAULT 'member',
    permissions TEXT[] NOT NULL DEFAULT '{}',
    created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    PRIMARY KEY (company_id, auth_user_id)
);

CREATE TABLE IF NOT EXISTS categories (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    name VARCHAR(160) NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    active BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE(company_id, name)
);

CREATE TABLE IF NOT EXISTS products (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    category_id UUID REFERENCES categories(id) ON DELETE SET NULL,
    name VARCHAR(160) NOT NULL,
    sku VARCHAR(80),
    barcode VARCHAR(80),
    description TEXT NOT NULL DEFAULT '',
    purchase_price NUMERIC(14,2) NOT NULL DEFAULT 0,
    sale_price NUMERIC(14,2) NOT NULL DEFAULT 0,
    stock NUMERIC(14,3) NOT NULL DEFAULT 0,
    minimum_stock NUMERIC(14,3) NOT NULL DEFAULT 0,
    image_path TEXT,
    active BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE(company_id, sku)
);

CREATE TABLE IF NOT EXISTS people (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    kind VARCHAR(20) NOT NULL CHECK (kind IN ('customer','supplier')),
    name VARCHAR(160) NOT NULL,
    document_type VARCHAR(40),
    document_number VARCHAR(80),
    address TEXT,
    phone VARCHAR(40),
    email VARCHAR(160),
    active BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS purchases (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    supplier_id UUID REFERENCES people(id),
    created_by UUID,
    document_type VARCHAR(40),
    document_number VARCHAR(80),
    subtotal NUMERIC(14,2) NOT NULL DEFAULT 0,
    tax NUMERIC(14,2) NOT NULL DEFAULT 0,
    total NUMERIC(14,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'accepted',
    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS purchase_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    purchase_id UUID NOT NULL REFERENCES purchases(id) ON DELETE CASCADE,
    product_id UUID NOT NULL REFERENCES products(id),
    quantity NUMERIC(14,3) NOT NULL CHECK (quantity > 0),
    purchase_price NUMERIC(14,2) NOT NULL,
    sale_price NUMERIC(14,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS sales (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    customer_id UUID REFERENCES people(id),
    created_by UUID,
    document_number VARCHAR(80),
    subtotal NUMERIC(14,2) NOT NULL DEFAULT 0,
    discount NUMERIC(14,2) NOT NULL DEFAULT 0,
    tax NUMERIC(14,2) NOT NULL DEFAULT 0,
    total NUMERIC(14,2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(40) NOT NULL DEFAULT 'cash',
    status VARCHAR(20) NOT NULL DEFAULT 'completed',
    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS sale_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    sale_id UUID NOT NULL REFERENCES sales(id) ON DELETE CASCADE,
    product_id UUID NOT NULL REFERENCES products(id),
    quantity NUMERIC(14,3) NOT NULL CHECK (quantity > 0),
    unit_price NUMERIC(14,2) NOT NULL,
    discount NUMERIC(14,2) NOT NULL DEFAULT 0,
    subtotal NUMERIC(14,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS inventory_movements (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    company_id UUID NOT NULL REFERENCES companies(id) ON DELETE CASCADE,
    product_id UUID NOT NULL REFERENCES products(id),
    movement_type VARCHAR(20) NOT NULL CHECK (movement_type IN ('purchase','sale','purchase_cancel','sale_cancel','adjustment')),
    quantity_delta NUMERIC(14,3) NOT NULL,
    reference_type VARCHAR(40),
    reference_id UUID,
    note TEXT,
    created_by UUID,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

ALTER TABLE companies ENABLE ROW LEVEL SECURITY;
ALTER TABLE memberships ENABLE ROW LEVEL SECURITY;
ALTER TABLE categories ENABLE ROW LEVEL SECURITY;
ALTER TABLE products ENABLE ROW LEVEL SECURITY;
ALTER TABLE people ENABLE ROW LEVEL SECURITY;
ALTER TABLE purchases ENABLE ROW LEVEL SECURITY;
ALTER TABLE purchase_items ENABLE ROW LEVEL SECURITY;
ALTER TABLE sales ENABLE ROW LEVEL SECURITY;
ALTER TABLE sale_items ENABLE ROW LEVEL SECURITY;
ALTER TABLE inventory_movements ENABLE ROW LEVEL SECURITY;

CREATE POLICY tenant_membership_companies ON companies
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = companies.id AND m.auth_user_id = auth.uid()))
    WITH CHECK (false);

CREATE POLICY tenant_membership_memberships ON memberships
    FOR ALL TO authenticated
    USING (auth_user_id = auth.uid())
    WITH CHECK (auth_user_id = auth.uid());

CREATE POLICY tenant_categories ON categories
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = categories.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = categories.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_products ON products
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = products.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = products.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_people ON people
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = people.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = people.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_purchases ON purchases
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = purchases.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = purchases.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_purchase_items ON purchase_items
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = purchase_items.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = purchase_items.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_sales ON sales
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = sales.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = sales.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_sale_items ON sale_items
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = sale_items.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = sale_items.company_id AND m.auth_user_id = auth.uid()));

CREATE POLICY tenant_inventory_movements ON inventory_movements
    FOR ALL TO authenticated
    USING (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = inventory_movements.company_id AND m.auth_user_id = auth.uid()))
    WITH CHECK (EXISTS (SELECT 1 FROM memberships m WHERE m.company_id = inventory_movements.company_id AND m.auth_user_id = auth.uid()));

