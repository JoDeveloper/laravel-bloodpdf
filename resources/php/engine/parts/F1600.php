<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1600 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l6 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 1128, 4622945017495814144);
__storeF64($l6 + 1120, $l3);
__storeF64($l6 + 1136, $l4);
__storeF64($l6 + 1144, $l5);
__storeI64($l6 + 1176, 4624971637328130867);
__storeI64($l6 + 1168, 4624971637328130867);
__storeI64($l6 + 1160, 4618441417868443648);
__storeI64($l6 + 1152, 4622945017495814144);
__storeI64($l6 + 1184, 0);
__storeI64($l6 + 1192, 0);
F687::run(($l6 + 1096) & 0xFFFFFFFF, $l1, 44);
$l7 = ($l6 + 1044) & 0xFFFFFFFF;
$l8 = ($l6 + 1016) & 0xFFFFFFFF;
$l9 = ($l6 + 960) & 0xFFFFFFFF;
$l10 = ($l6 + 992) & 0xFFFFFFFF;
$l11 = ($l6 + 936) & 0xFFFFFFFF;
$l12 = ((($l6 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l6 + 392) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l6 + 552) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ($l6 + 873) & 0xFFFFFFFF;
$l16 = ((($l6 + 27) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l17 = (($l6 + 632) & 0xFFFFFFFF) | 1;
$l18 = ((($l6 + 90) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = ($l6 + 793) & 0xFFFFFFFF;
$l20 = ((($l6 + 249) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$t0 = __loadI32($l6 + 1096);
$l21 = $t0;
$t1 = __loadI64($l6 + 1104);
$l22 = $t1;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l23 === $l22);
if ($t2) { break 2; }
F64::run(($l6 + 1072) & 0xFFFFFFFF, ($l21 + (__mul32((($l23 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l23 = __add64($l23, 1);
$t3 = __loadI64($l6 + 1080);
$l27 = $t3;
$l28 = $l27;
$t4 = __loadI32($l6 + 1072);
$l29 = $t4;
$l1 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l28 === 0);
if ($t5) { break 1; }
__storeI328($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI328($l9 + 16, 0);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l8, 0);
__storeI64($l8 + 8, 0);
__storeI328($l6 + 1008, 2);
__storeI328($l6 + 984, 0);
__storeI328($l6 + 1032, 2);
__storeI328($l6 + 792, 0);
__storeI328($l6 + 872, 0);
__storeI328($l6 + 632, 0);
__storeI32($l6 + 1040, 309776);
__storeI64($l7 + 15, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
__storeI3216($l6 + 1067, 1);
F1787::run(($l6 + 552) & 0xFFFFFFFF, $l1, $l2, ($l6 + 1120) & 0xFFFFFFFF);
do {
do {
$t6 = __loadI328U($l6 + 552);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI64($l6 + 1088);
F69::run($l29, $l27, $t8);
__copy($__bloodpdfEngineM, $l20, $l14, 72);
__storeI328($l6 + 792, 1);
__copy($__bloodpdfEngineM, $l19, ($l6 + 249) & 0xFFFFFFFF, 79);
break 2;
} while (false);
F1788::run(($l6 + 392) & 0xFFFFFFFF, $l1, $l2, ($l6 + 1120) & 0xFFFFFFFF);
do {
$t9 = __loadI328U($l6 + 392);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l6 + 1088);
F69::run($l29, $l27, $t11);
__copy($__bloodpdfEngineM, $l18, $l13, 152);
__storeI328($l6 + 632, 1);
__copy($__bloodpdfEngineM, $l17, ($l6 + 90) & 0xFFFFFFFF, 159);
break 2;
} while (false);
F1789::run(($l6 + 328) & 0xFFFFFFFF, $l1, $l2, ($l6 + 1120) & 0xFFFFFFFF);
$t12 = __loadI328U($l6 + 328);
$t13 = ($t12 === 0);
if ($t13) { break 3; }
$t14 = __loadI64($l6 + 1088);
F69::run($l29, $l27, $t14);
__copy($__bloodpdfEngineM, $l16, $l12, 56);
__storeI328($l6 + 872, 1);
__copy($__bloodpdfEngineM, $l15, ($l6 + 27) & 0xFFFFFFFF, 63);
} while (false);
do {
$t15 = __ltu64($l24, $l25);
if ($t15) { break 1; }
$t16 = ($l24 === -1);
if ($t16) { break 5; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l26, $l24, $l25, 440, 855218581);
$t17 = __loadI32($l6 + 8);
$l26 = $t17;
$t18 = __loadI64($l6 + 16);
$l25 = $t18;
} while (false);
__copy($__bloodpdfEngineM, ($l26 + (__mul32((($l24 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF, ($l6 + 632) & 0xFFFFFFFF, 440);
$l24 = __add64($l24, 1);
continue 5;
} while (false);
$t19 = __loadI64($l6 + 1088);
F69::run($l29, $l27, $t19);
continue 4;
} while (false);
$l28 = __add64($l28, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
F1790::run(($l6 + 632) & 0xFFFFFFFF);
continue 1;
}
} while (false);
break;
}
F44::run(427609290, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = __loadI64($l6 + 1112);
F69::run($l21, $l22, $t20);
__storeI64($l0 + 16, $l25);
__storeI64($l0 + 8, $l24);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l26);
$__bloodpdfEngineG0 = ($l6 + 1200) & 0xFFFFFFFF;
}
}
