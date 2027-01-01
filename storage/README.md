# Storage directory

The local `storage/` directory is not used for permanent product, user or company files.

Persistent binary files must use Supabase Storage. Database records must store only the bucket and object path, such as `companies/{company_id}/products/{filename}`.

Do not place credentials or private uploads in this directory.
