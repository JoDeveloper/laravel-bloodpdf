<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1737 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l4 & 1) === 0))) { goto B11; }
F880::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l3);
$l6 = (namespace\__loadI64($l5 + 32));
goto B10;
B11:
F881::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
$l6 = (namespace\__loadI64($l5 + 48));
B10:
if (((($l6 & 255) !== 1))) { goto B24; }
$l6 = (($l6 >> 32) & 4294967295);
$t4 = namespace\__loadI64($l1 + 736);
if (((($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B27; }
namespace\f48(1889243560, 16);
namespace\__trap();
B27:
$l4 = ((namespace\__loadI32($l1 + 728)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 3086)) === 0))) { goto B24; }
if ((((namespace\__loadI328U((($l4 + 3035) & 0xFFFFFFFF))) === 20))) { goto B24; }
if ((((namespace\__loadI328U($l4 + 3036)) === 2))) { goto B24; }
$t13 = namespace\__loadI32($l4 + 2144);
$l6 = (namespace\__loadI64($l4 + 2152));
F879::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l4, (($l6 === 0)) ? 1299392 : $t13, $l6, $l3);
namespace\__storeI64($l5 + 216, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l5 + 8)));
$l1 = (namespace\__loadI328U((($l4 + 3035) & 0xFFFFFFFF)));
if ((($l1 > 7))) { goto B58; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 168)) { goto B57; }
B58:
if (((F1212::run($l1)) & 1)) { goto B57; }
if ((((namespace\__loadI328U($l4 + 3087)) === 0))) { goto B56; }
B57:
F1622::run($l0, $l2, $l4, ($l5 + 200) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 216)) < 1))) { goto B23; }
namespace\f64(($l5 + 200) & 0xFFFFFFFF);
goto B23;
B56:
F1545::run(($l5 + 160) & 0xFFFFFFFF, $l2, ($l5 + 200) & 0xFFFFFFFF, $l4);
$l6 = (namespace\__loadI64($l5 + 216));
$t28 = namespace\__loadI64($l5 + 208);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t28;
if ((($l6 < 1))) { goto B85; }
namespace\f64(($l5 + 200) & 0xFFFFFFFF);
B85:
if ((($l7 !== 0))) { goto B90; }
namespace\__copy($__bloodpdfEngineM, $l0, ($l5 + 160) & 0xFFFFFFFF, 40);
goto B23;
B90:
$l8 = 0.0;
F143::run(($l5 + 128) & 0xFFFFFFFF, $l4, 0.0);
F144::run(($l5 + 96) & 0xFFFFFFFF, $l4);
F551::run(($l5 + 64) & 0xFFFFFFFF, $l4, 0.0);
$l9 = 0.0;
$t31 = namespace\__loadF64($l5 + 152);
$t32 = namespace\__loadF64($l5 + 136);
$t33 = namespace\__loadF64($l5 + 120);
$t34 = namespace\__loadF64($l5 + 104);
$t35 = namespace\__loadF64($l5 + 88);
$t36 = namespace\__loadF64($l5 + 72);
$l10 = (((($t31 + $t32) + $t33) + $t34) + $t35) + $t36;
$t37 = namespace\__loadF64($l5 + 160);
$l11 = $l10 + $t37;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B101; }
$l9 = $l11;
if ((($l11 != (0.0)))) { goto B101; }
$l9 = 0.0;
B101:
$t40 = namespace\__loadF64($l5 + 168);
$l10 = $l10 + $t40;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B118; }
$l8 = $l10;
if ((($l10 != (0.0)))) { goto B118; }
$l8 = 0.0;
B118:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l8);
namespace\__storeF64($l0, $l9);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
goto B23;
B24:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
B23:
$__bloodpdfEngineG0 = ($l5 + 224) & 0xFFFFFFFF;
}
}
