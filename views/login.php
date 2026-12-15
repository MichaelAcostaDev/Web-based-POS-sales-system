<!DOCTYPE html>
<html lang="en">

<head>
    <script>
        (function(w, i, g) {
            w[g] = w[g] || [];
            if (typeof w[g].push == 'function') w[g].push(i)
        })
        (window, 'GTM-WHH7CJ83', 'google_tags_first_party');
    </script>
    <script>
        (function(w, d, s, l) {
            w[l] = w[l] || [];
            (function() {
                w[l].push(arguments);
            })('set', 'developer_id.dYzg1YT', true);
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s);
            j.async = true;
            j.src = '/wzrt/';
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer');
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | Log in</title>

    <?php
    $ruta = "../public/";
    ?>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo $ruta; ?>plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?php echo $ruta; ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo $ruta; ?>dist/css/adminlte.min.css?v=3.2.0">
    <script data-cfasync="false" nonce="bb9b3060-eb03-4ef3-9fbc-d445a0601284">
        try {
            (function(w, d) {
                ! function(lh, li, lj, lk) {
                    if (lh.zaraz) console.error("zaraz is loaded twice");
                    else {
                        lh[lj] = lh[lj] || {};
                        lh[lj].executed = [];
                        lh.zaraz = {
                            deferred: [],
                            listeners: []
                        };
                        lh.zaraz._v = "20";
                        lh.zaraz._n = "bb9b3060-eb03-4ef3-9fbc-d445a0601284";
                        lh.zaraz.q = [];
                        lh.zaraz._f = function(ll) {
                            return async function() {
                                var lm = Array.prototype.slice.call(arguments);
                                lh.zaraz.q.push({
                                    m: ll,
                                    a: lm
                                })
                            }
                        };
                        for (const ln of ["track", "set", "debug"]) lh.zaraz[ln] = lh.zaraz._f(ln);
                        lh.zaraz.init = () => {
                            var lo = li.getElementsByTagName(lk)[0],
                                lp = li.createElement(lk),
                                lq = li.getElementsByTagName("title")[0];
                            lq && (lh[lj].t = li.getElementsByTagName("title")[0].text);
                            lh[lj].x = Math.random();
                            lh[lj].w = lh.screen.width;
                            lh[lj].h = lh.screen.height;
                            lh[lj].j = lh.innerHeight;
                            lh[lj].e = lh.innerWidth;
                            lh[lj].l = lh.location.href;
                            lh[lj].r = li.referrer;
                            lh[lj].k = lh.screen.colorDepth;
                            lh[lj].n = li.characterSet;
                            lh[lj].o = (new Date).getTimezoneOffset();
                            if (lh.dataLayer)
                                for (const lr of Object.entries(Object.entries(dataLayer).reduce((ls, lt) => ({
                                        ...ls[1],
                                        ...lt[1]
                                    }), {}))) zaraz.set(lr[0], lr[1], {
                                    scope: "page"
                                });
                            lh[lj].q = [];
                            for (; lh.zaraz.q.length;) {
                                const lu = lh.zaraz.q.shift();
                                lh[lj].q.push(lu)
                            }
                            lp.defer = !0;
                            for (const lv of [localStorage, sessionStorage]) Object.keys(lv || {}).filter(lx => lx.startsWith("_zaraz_")).forEach(lw => {
                                try {
                                    lh[lj]["z_" + lw.slice(7)] = JSON.parse(lv.getItem(lw))
                                } catch {
                                    lh[lj]["z_" + lw.slice(7)] = lv.getItem(lw)
                                }
                            });
                            lp.referrerPolicy = "origin";
                            lp.src = "/cdn-cgi/zaraz/s.js?z=" + btoa(encodeURIComponent(JSON.stringify(lh[lj])));
                            lo.parentNode.insertBefore(lp, lo)
                        };
                        ["complete", "interactive"].includes(li.readyState) ? zaraz.init() : lh.addEventListener("DOMContentLoaded", zaraz.init)
                    }
                }(w, d, "zarazData", "script");
                window.zaraz._p = async bb => new Promise(bc => {
                    if (bb) {
                        bb.e && bb.e.forEach(bd => {
                            try {
                                const be = d.querySelector("script[nonce]"),
                                    bf = be?.nonce || be?.getAttribute("nonce"),
                                    bg = d.createElement("script");
                                bf && (bg.nonce = bf);
                                bg.innerHTML = bd;
                                bg.onload = () => {
                                    d.head.removeChild(bg)
                                };
                                d.head.appendChild(bg)
                            } catch (bh) {
                                console.error(`Error executing script: ${bd}\n`, bh)
                            }
                        });
                        Promise.allSettled((bb.f || []).map(bi => fetch(bi[0], bi[1])))
                    }
                    bc()
                });
                zaraz._p({
                    "e": ["(function(w,d){})(window,document)"]
                });
            })(window, document)
        } catch (e) {
            throw fetch("/cdn-cgi/zaraz/t"), e;
        };
    </script>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="<?php echo $ruta; ?>index2.html"><b>Admin</b>LTE</a>
        </div>
        <!-- /.login-logo -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <form method="post" id="formularioLogin" name="formularioLogin">
                    <div class="input-group mb-3">
                        <input type="text" id="login" name="login" class="form-control" placeholder="Email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" id="clave" name="clave" class="form-control" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>

                <p class="mb-1">
                    <a href="forgot-password.html">I forgot my password</a>
                </p>
                <p class="mb-0">
                    <a href="register.html" class="text-center">Register a new membership</a>
                </p>
            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="<?php echo $ruta; ?>plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?php echo $ruta; ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?php echo $ruta; ?>dist/js/adminlte.min.js?v=3.2.0"></script>

    <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"2437d112162f4ec4b63c3ca0eb38fb20","r":1,"spa":2}' crossorigin="anonymous"></script>
    <!-- Custom JavaScript -->
    <script src="/views/codigosJS/login.js"></script>

</body>

</html>