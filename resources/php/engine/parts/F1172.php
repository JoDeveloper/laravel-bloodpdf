<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1172 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__bloodpdfEngineG0 - 3408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 2584));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B23; }
$l5 = (namespace\__loadI32($l1 + 2576));
$l6 = ($l2 & 0xFFFFFFFF);
$l7 = ($l5 + ((($l6 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 638)) !== 1))) { goto B23; }
if (((namespace\__loadI328U($l7)))) { goto B23; }
$l8 = (namespace\__loadI64($l7 + 88));
$l9 = (namespace\__loadI64($l7 + 136));
if (((((F979::run($l8, $l9)) & 1) === 0))) { goto B23; }
$l10 = 0;
if ((((namespace\__loadI64($l1 + 2592)) !== 0))) { goto B46; }
namespace\__store24($l3 + 3384, 0, $l4, $l5);
F995::run(($l3 + 3384) & 0xFFFFFFFF, $l4, $l4, 1336536979);
$l5 = (namespace\__loadI32($l3 + 3384));
$l4 = (namespace\__loadI64($l3 + 3392));
$l11 = (namespace\__loadI64($l3 + 3400));
namespace\__store24($l1 + 2576, $l11, $l4, $l5);
$l10 = (int)(($l11 === 0));
B46:
$l12 = ($l5 + ((($l6 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l12 + 80));
namespace\__storeI64($l12 + 80, 0);
$l13 = (namespace\__loadI64($l12 + 88));
namespace\__storeI64($l12 + 88, 0);
$l14 = (namespace\__loadI64($l12 + 96));
namespace\__storeI64($l12 + 96, 0);
namespace\__storeI64($l3 + 3376, $l14);
namespace\__storeI64($l3 + 3368, $l13);
namespace\__storeI64($l3 + 3360, $l11);
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B22; }
$l11 = (namespace\__loadI64($l0 + 736));
$l7 = (namespace\__loadI32($l12 + 624));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B83; }
$l7 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B82;
B83:
if ((($l11 === 0))) { goto B21; }
$l7 = (namespace\__loadI32($l0 + 728));
B82:
namespace\__copy($__bloodpdfEngineM, ($l3 + 136) & 0xFFFFFFFF, $l7, 3152);
F130::run(($l3 + 136) & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l12 + 628));
namespace\f70(($l3 + 16) & 0xFFFFFFFF, 0, 0, 0, 40, 1336536979);
$l11 = (namespace\__loadI64($l3 + 24));
$l7 = (namespace\__loadI32($l3 + 16));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 3376)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 3368)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 3360)));
namespace\__storeI3216($l7 + 36, 8);
namespace\__storeI32($l7 + 32, $l15);
namespace\__storeI6432($l7 + 25, 0);
namespace\__storeI328($l7 + 24, 0);
namespace\__storeI648((($l7 + 31) & 0xFFFFFFFF), 0);
namespace\__storeI6416((($l7 + 29) & 0xFFFFFFFF), 0);
$t32 = namespace\__loadI32($l12 + 272);
$l13 = (namespace\__loadI64($l12 + 280));
$t34 = namespace\__loadI32($l12 + 296);
$l14 = (namespace\__loadI64($l12 + 304));
$t36 = namespace\__loadI328U($l12 + 642);
F980::run(($l3 + 3288) & 0xFFFFFFFF, $l0, $l7, 1, (($l13 === 0)) ? 1299584 : $t32, $l13, (($l14 === 0)) ? 1299584 : $t34, $l14, ($l3 + 136) & 0xFFFFFFFF, $l9, $l8, $t36);
namespace\f888(($l3 + 136) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l14 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l16 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l3 + 128, $l16);
namespace\__storeI64($l3 + 120, $l14);
namespace\__storeI64($l3 + 112, $l13);
F990::run($l7, 1, $l11);
if ((($l10 === 0))) { goto B142; }
namespace\__store24($l3 + 3384, 0, $l4, $l5);
F995::run(($l3 + 3384) & 0xFFFFFFFF, $l4, $l4, 1336536979);
$l5 = (namespace\__loadI32($l3 + 3384));
$l4 = (namespace\__loadI64($l3 + 3392));
namespace\__store24($l1 + 2576, (namespace\__loadI64($l3 + 3400)), $l4, $l5);
B142:
$l7 = (($l6 * 648) & 0xFFFFFFFF);
$l0 = ($l5 + $l7) & 0xFFFFFFFF;
$t44 = namespace\__loadI32($l0 + 80);
$t45 = namespace\__loadI64($l0 + 88);
$t46 = namespace\__loadI64($l0 + 96);
F1219::run($t44, $t45, $t46);
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l3 + 128)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l3 + 120)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l3 + 112)));
$l12 = (namespace\__loadI32($l1 + 2576));
$l5 = ($l12 + $l7) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 643)) !== 1))) { goto B172; }
$l11 = (namespace\__loadI64((($l5 + 400) & 0xFFFFFFFF)));
$l4 = ((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l11 : $l9;
$t54 = namespace\__loadI32($l5 + 392);
$l0 = (($l11 === 0)) ? 1299584 : $t54;
$l7 = (namespace\__loadI32($l3 + 3288));
$l11 = (namespace\__loadI64($l3 + 3296));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B172; }
if ((($l11 === 0))) { goto B20; }
F1220::run($l7, $l0, 0);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
B172:
$l13 = (namespace\__loadI64($l1 + 2584));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B19; }
if ((((namespace\__loadI328U($l5 + 644)) !== 1))) { goto B206; }
namespace\f20($l3, $l8, 0, $l9, 0);
if ((((namespace\__loadI64($l3 + 8)) !== 0))) { goto B17; }
$l4 = (namespace\__loadI64((($l5 + 424) & 0xFFFFFFFF)));
$l2 = ((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l4 : $l9;
$t66 = namespace\__loadI32($l5 + 416);
$l0 = (($l4 === 0)) ? 1299584 : $t66;
$t67 = namespace\__loadI32($l3 + 3288);
$l4 = (namespace\__loadI64($l3));
$l7 = ($t67 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l3 + 3296));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B206; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B18; }
F1220::run($l7, $l0, 0);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
B206:
namespace\__copy($__bloodpdfEngineM, ($l3 + 40) & 0xFFFFFFFF, ($l3 + 3288) & 0xFFFFFFFF, 72);
if ((((namespace\__loadI64($l1 + 2592)) !== 0))) { goto B240; }
namespace\__store24($l3 + 3384, 0, $l13, $l12);
F995::run(($l3 + 3384) & 0xFFFFFFFF, $l13, $l13, 1336536979);
$l12 = (namespace\__loadI32($l3 + 3384));
$l2 = (namespace\__loadI64($l3 + 3392));
namespace\__store24($l1 + 2576, (namespace\__loadI64($l3 + 3400)), $l2, $l12);
B240:
$l1 = ($l12 + ((($l6 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B259; }
F989::run($l1);
B259:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l3 + 33) & 0xFFFFFFFF, 79);
B23:
$__bloodpdfEngineG0 = ($l3 + 3408) & 0xFFFFFFFF;
return;
B22:
namespace\f48(668268489, 58);
namespace\__trap();
B21:
namespace\f48(668268489, 80);
namespace\__trap();
B20:
namespace\f48(668268489, 160);
namespace\__trap();
B19:
namespace\f48(668268489, 167);
namespace\__trap();
B18:
namespace\f48(668268489, 192);
namespace\__trap();
B17:
namespace\f45(668268489, 185);
namespace\__trap();
}
}
