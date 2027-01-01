<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F356 {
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l2))) { goto B51; }
$l11 = ($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l11 + 80));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B60; }
$t3 = namespace\__loadI32($l11 + 72);
F2298::run(($l3 + 24) & 0xFFFFFFFF, ($t3 + $l13) & 0xFFFFFFFF, $l10);
$l14 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 1488, $l14);
namespace\__storeI64($l3 + 1480, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 1472, (namespace\__loadI64($l3 + 24)));
F2299::run(($l3 + 1440) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF, ($l3 + 1500) & 0xFFFFFFFF, ($l3 + 1472) & 0xFFFFFFFF, 1245360);
if ((($l14 < 1))) { goto B75; }
namespace\f64(($l3 + 1472) & 0xFFFFFFFF);
B75:
namespace\f64($l6);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 24) & 0xFFFFFFFF;
continue 1;
}
B60:
$l15 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l16 = ($l4 ^ 4294967295);
$l14 = (namespace\__loadI64($l11 + 8));
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B91; }
$l18 = 0;
$l13 = ((namespace\__loadI32($l11)) + $l17) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64((($l13 + 64) & 0xFFFFFFFF)));
$t12 = namespace\__loadI64((($l13 + 56) & 0xFFFFFFFF));
if (((((int)((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t12) === 0))) === 0))) { goto B98; }
$l19 = 0;
$l20 = 1097744;
$l21 = 0;
$l12 = 0;
goto B97;
B98:
F2298::run($l3, ($l13 + 48) & 0xFFFFFFFF, $l10);
$l12 = (namespace\__loadI64($l3 + 16));
$l19 = (namespace\__loadI64($l3 + 8));
$l21 = (namespace\__loadI32($l3 + 4));
$l20 = (namespace\__loadI32($l3));
B97:
namespace\__storeI64($l3 + 1432, $l12);
namespace\__storeI64($l3 + 1424, $l19);
namespace\__storeI32($l3 + 1420, $l21);
namespace\__storeI32($l3 + 1416, $l20);
$l20 = (namespace\__loadI32((($l13 + 100) & 0xFFFFFFFF)));
if ((($l20 === 0))) { goto B126; }
$l18 = $l20;
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l19) === 0))) { goto B126; }
F2299::run(($l3 + 1384) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF, ($l3 + 1500) & 0xFFFFFFFF, ($l3 + 1416) & 0xFFFFFFFF, 1245360);
$l18 = (namespace\__loadI32($l3 + 1384));
namespace\f64($l5);
B126:
$l12 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l3 + 1296, $l12);
namespace\__storeI64($l3 + 1288, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l3 + 1280, (namespace\__loadI64($l13)));
if ((($l12 > 0))) { goto B147; }
if ((($l12 !== -5764607523034234880))) { goto B146; }
B147:
namespace\f73(($l3 + 1280) & 0xFFFFFFFF);
B146:
namespace\__storeI64($l9 + 16, (namespace\__loadI64((($l13 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 8, (namespace\__loadI64((($l13 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9, (namespace\__loadI64((($l13 + 24) & 0xFFFFFFFF))));
F1761::run($l9);
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 1432)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 1424)));
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 1416)));
namespace\__storeI64($l7, (namespace\__loadI64((($l13 + 72) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 8, (namespace\__loadI64((($l13 + 80) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 16, (namespace\__loadI64((($l13 + 88) & 0xFFFFFFFF))));
F1762::run($l7);
namespace\__storeI32($l3 + 1380, $l18);
namespace\__storeI32($l3 + 1376, $l4);
$t36 = namespace\f74(($l3 + 1752) & 0xFFFFFFFF, 104, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t36, ($l3 + 1280) & 0xFFFFFFFF, 104);
if ((($l16 === 0))) { goto B50; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B91:
$l12 = (namespace\__loadI64($l11 + 32));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B191; }
$t40 = namespace\__loadI32($l11 + 24);
namespace\__copy($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, ($t40 + $l13) & 0xFFFFFFFF, 920);
F2300::run(($l3 + 360) & 0xFFFFFFFF);
$t41 = namespace\f74(($l3 + 1728) & 0xFFFFFFFF, 920, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t41, ($l3 + 360) & 0xFFFFFFFF, 920);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 920) & 0xFFFFFFFF;
continue 1;
}
B191:
$l12 = (namespace\__loadI64($l11 + 56));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B209; }
$t44 = namespace\__loadI32($l11 + 48);
namespace\__copy($__bloodpdfEngineM, ($l3 + 248) & 0xFFFFFFFF, ($t44 + $l13) & 0xFFFFFFFF, 112);
F2301::run(($l3 + 248) & 0xFFFFFFFF);
$t45 = namespace\f74(($l3 + 1704) & 0xFFFFFFFF, 112, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t45, ($l3 + 248) & 0xFFFFFFFF, 112);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
continue 1;
}
B209:
$l12 = (namespace\__loadI64($l11 + 104));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B227; }
$t48 = namespace\__loadI32($l11 + 96);
namespace\__copy($__bloodpdfEngineM, ($l3 + 168) & 0xFFFFFFFF, ($t48 + $l13) & 0xFFFFFFFF, 80);
F2112::run(($l3 + 168) & 0xFFFFFFFF);
$t49 = namespace\f74(($l3 + 1680) & 0xFFFFFFFF, 80, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t49, ($l3 + 168) & 0xFFFFFFFF, 80);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 80) & 0xFFFFFFFF;
continue 1;
}
B227:
$l12 = (namespace\__loadI64($l11 + 128));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l12 === 0))) === 0))) { goto B247; }
$l10 = $l15;
continue 2;
B247:
$t52 = namespace\__loadI32($l11 + 120);
namespace\__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($t52 + $l13) & 0xFFFFFFFF, 120);
F2302::run(($l3 + 48) & 0xFFFFFFFF);
$t53 = namespace\f74(($l3 + 1656) & 0xFFFFFFFF, 120, 1029738173);
namespace\__copy($__bloodpdfEngineM, $t53, ($l3 + 48) & 0xFFFFFFFF, 120);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 120) & 0xFFFFFFFF;
continue 1;
}
break;
}
B51:
F318::run(($l3 + 1528) & 0xFFFFFFFF);
$t54 = namespace\__loadI32($l3 + 1504);
$l14 = (namespace\__loadI64($l3 + 1512));
$l13 = (namespace\__loadI32($l3 + 1752));
$l12 = (namespace\__loadI64($l3 + 1760));
F2303::run((($l14 === 0)) ? 1299072 : $t54, $l14, $l13, $l12);
$t58 = namespace\__loadI32($l3 + 1728);
$t59 = namespace\__loadI64($l3 + 1736);
F2304::run((($l12 === 0)) ? 1299072 : $l13, $l12, $t58, $t59, 595.28, 841.89);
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
B50:
namespace\f45(514869086, 96);
namespace\__trap();
}
}
