<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F305 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l3 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 1752);
namespace\__storeI64($l3 + 1728, 0);
namespace\__storeI64($l3 + 1736, 0);
namespace\__storeI64($l3 + 1744, 0);
namespace\__storeI64($l3 + 1704, 0);
namespace\__storeI64($l3 + 1712, 0);
namespace\__storeI64($l3 + 1720, 0);
namespace\__storeI64($l3 + 1680, 0);
namespace\__storeI64($l3 + 1688, 0);
namespace\__storeI64($l3 + 1696, 0);
namespace\__storeI64($l3 + 1656, 0);
namespace\__storeI64($l3 + 1664, 0);
namespace\__storeI64($l3 + 1672, 0);
$l4 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 1528) & 0xFFFFFFFF, 0, 128);
namespace\__zero24($l3 + 1504);
namespace\__storeI32($l3 + 1500, 1);
$l5 = ((($l3 + 1384) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = ((($l3 + 1440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l3 + 1280) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l8 = ((($l3 + 1280) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l9 = ((($l3 + 1280) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l2))) { goto B55; }
$l12 = ($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l12 + 80));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B64; }
$t3 = namespace\__loadI32($l12 + 72);
F2364::run(($l3 + 24) & 0xFFFFFFFF, ($t3 + $l14) & 0xFFFFFFFF, $l10);
$l15 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 1488, $l15);
namespace\__storeI64($l3 + 1480, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 1472, (namespace\__loadI64($l3 + 24)));
F2365::run(($l3 + 1440) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF, ($l3 + 1500) & 0xFFFFFFFF, ($l3 + 1472) & 0xFFFFFFFF, 1245920);
if ((($l15 < 1))) { goto B79; }
namespace\f64(($l3 + 1472) & 0xFFFFFFFF);
B79:
namespace\f64($l6);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 1;
}
B64:
$l16 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l17 = ($l4 ^ 4294967295);
$l18 = (namespace\__loadI64($l12 + 8));
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B95; }
$l15 = (namespace\__loadI64($l3 + 1760));
if ((((32767 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B95; }
if ((((262143 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B95; }
$l20 = (\is_int($v64 = 262144 - $l11) ? $v64 : namespace\__sub64(262144, $l11));
$l14 = ((namespace\__loadI32($l12)) + $l19) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64((($l14 + 32) & 0xFFFFFFFF)));
if ((($l15 === 0))) { goto B111; }
if (((($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B95; }
B111:
$l21 = 0;
$l15 = (namespace\__loadI64((($l14 + 64) & 0xFFFFFFFF)));
$t18 = namespace\__loadI64((($l14 + 56) & 0xFFFFFFFF));
if (((((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t18) === 0))) === 0))) { goto B119; }
$l22 = 0;
$l23 = 1098293;
$l24 = 0;
$l15 = 0;
goto B118;
B119:
F2364::run($l3, ($l14 + 48) & 0xFFFFFFFF, $l10);
$l15 = (namespace\__loadI64($l3 + 16));
$l22 = (namespace\__loadI64($l3 + 8));
$l24 = (namespace\__loadI32($l3 + 4));
$l23 = (namespace\__loadI32($l3));
B118:
namespace\__storeI64($l3 + 1432, $l15);
namespace\__storeI64($l3 + 1424, $l22);
namespace\__storeI32($l3 + 1420, $l24);
namespace\__storeI32($l3 + 1416, $l23);
$l23 = (namespace\__loadI32((($l14 + 100) & 0xFFFFFFFF)));
if ((($l23 === 0))) { goto B145; }
$l21 = $l23;
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l22) === 0))) { goto B145; }
F2365::run(($l3 + 1384) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF, ($l3 + 1500) & 0xFFFFFFFF, ($l3 + 1416) & 0xFFFFFFFF, 1245920);
$l21 = (namespace\__loadI32($l3 + 1384));
namespace\f64($l5);
B145:
$l23 = ($l14 + 24) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l3 + 1296, $l15);
namespace\__storeI64($l3 + 1288, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l3 + 1280, (namespace\__loadI64($l14)));
if ((($l15 > 0))) { goto B167; }
if ((($l15 !== -5764607523034234880))) { goto B166; }
B167:
namespace\f115(($l3 + 1280) & 0xFFFFFFFF);
B166:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l23 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l23)));
F2366::run($l9);
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 1432)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 1424)));
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 1416)));
namespace\__storeI64($l7, (namespace\__loadI64((($l14 + 72) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 8, (namespace\__loadI64((($l14 + 80) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 16, (namespace\__loadI64((($l14 + 88) & 0xFFFFFFFF))));
F2361::run($l7);
namespace\__storeI32($l3 + 1380, $l21);
namespace\__storeI32($l3 + 1376, $l4);
$t42 = namespace\f69(($l3 + 1752) & 0xFFFFFFFF, 104, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t42, ($l3 + 1280) & 0xFFFFFFFF, 104);
if ((($l17 === 0))) { goto B54; }
$l11 = ((($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 + $l11) ? $v64 : namespace\__add64($l13, $l11))) : 262144;
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l19 = ($l19 + 104) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B95:
$l13 = (namespace\__loadI64($l12 + 32));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B212; }
$t46 = namespace\__loadI32($l12 + 24);
namespace\__copy($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, ($t46 + $l14) & 0xFFFFFFFF, 920);
F2367::run(($l3 + 360) & 0xFFFFFFFF);
$t47 = namespace\f69(($l3 + 1728) & 0xFFFFFFFF, 920, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t47, ($l3 + 360) & 0xFFFFFFFF, 920);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 920) & 0xFFFFFFFF;
continue 1;
}
B212:
$l13 = (namespace\__loadI64($l12 + 56));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B230; }
$t50 = namespace\__loadI32($l12 + 48);
namespace\__copy($__bloodpdfEngineM, ($l3 + 248) & 0xFFFFFFFF, ($t50 + $l14) & 0xFFFFFFFF, 112);
F2368::run(($l3 + 248) & 0xFFFFFFFF);
$t51 = namespace\f69(($l3 + 1704) & 0xFFFFFFFF, 112, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t51, ($l3 + 248) & 0xFFFFFFFF, 112);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 112) & 0xFFFFFFFF;
continue 1;
}
B230:
$l13 = (namespace\__loadI64($l12 + 104));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B248; }
$t54 = namespace\__loadI32($l12 + 96);
namespace\__copy($__bloodpdfEngineM, ($l3 + 168) & 0xFFFFFFFF, ($t54 + $l14) & 0xFFFFFFFF, 80);
F2153::run(($l3 + 168) & 0xFFFFFFFF);
$t55 = namespace\f69(($l3 + 1680) & 0xFFFFFFFF, 80, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t55, ($l3 + 168) & 0xFFFFFFFF, 80);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 80) & 0xFFFFFFFF;
continue 1;
}
B248:
$l13 = (namespace\__loadI64($l12 + 128));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l13 === 0))) === 0))) { goto B268; }
$l10 = $l16;
continue 2;
B268:
$t58 = namespace\__loadI32($l12 + 120);
namespace\__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($t58 + $l14) & 0xFFFFFFFF, 120);
F2369::run(($l3 + 48) & 0xFFFFFFFF);
$t59 = namespace\f69(($l3 + 1656) & 0xFFFFFFFF, 120, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t59, ($l3 + 48) & 0xFFFFFFFF, 120);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 120) & 0xFFFFFFFF;
continue 1;
}
break;
}
B55:
F340::run(($l3 + 1528) & 0xFFFFFFFF);
$t60 = namespace\__loadI32($l3 + 1504);
$l15 = (namespace\__loadI64($l3 + 1512));
$l12 = (namespace\__loadI32($l3 + 1752));
$l13 = (namespace\__loadI64($l3 + 1760));
F2370::run((($l15 === 0)) ? 1299584 : $t60, $l15, $l12, $l13);
$t64 = namespace\__loadI32($l3 + 1728);
$t65 = namespace\__loadI64($l3 + 1736);
F2371::run((($l13 === 0)) ? 1299584 : $l12, $l13, $t64, $t65, 595.28, 841.89);
namespace\__zero24($l0 + 144);
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 1752)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 1760)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 1728)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 1736)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 1744)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l3 + 1504)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l3 + 1512)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l3 + 1520)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l3 + 1720)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l3 + 1712)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l3 + 1704)));
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l3 + 1680)));
namespace\__storeI64($l0 + 104, (namespace\__loadI64($l3 + 1688)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l3 + 1696)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l3 + 1656)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l3 + 1664)));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l3 + 1672)));
$__bloodpdfEngineG0 = ($l3 + 1776) & 0xFFFFFFFF;
return;
B54:
namespace\f45(514869086, 141);
namespace\__trap();
}
}
