<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1807 {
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
$l6 = ($__bloodpdfEngineG0 - 1088) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 1032, 0);
__storeI64($l6 + 1024, 4618441417868443648);
__storeI64($l6 + 1016, 4622945017495814144);
__storeI64($l6 + 992, 4622945017495814144);
__storeI64($l6 + 1040, 0);
__storeI64($l6 + 1064, 0);
__storeI64($l6 + 1056, 4624971637328130867);
__storeI64($l6 + 1048, 4624971637328130867);
__storeI64($l6 + 1072, 0);
__storeI328($l6 + 1080, 0);
__storeF64($l6 + 1008, $l5);
__storeF64($l6 + 1000, $l4);
__storeF64($l6 + 984, $l3);
__storeI64($l6 + 960, 0);
__storeI64($l6 + 968, 0);
__storeI64($l6 + 976, 0);
F970::run(($l6 + 192) & 0xFFFFFFFF, $l1, 44);
$l7 = ($l6 + 932) & 0xFFFFFFFF;
$l8 = ($l6 + 904) & 0xFFFFFFFF;
$l9 = ($l6 + 848) & 0xFFFFFFFF;
$l10 = ($l6 + 880) & 0xFFFFFFFF;
$l11 = ($l6 + 824) & 0xFFFFFFFF;
$l12 = ((($l6 + 216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l6 + 280) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l6 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ($l6 + 761) & 0xFFFFFFFF;
$l16 = ($l6 + 16) & 0xFFFFFFFF;
$l17 = (($l6 + 520) & 0xFFFFFFFF) | 1;
$l18 = ($l6 + 681) & 0xFFFFFFFF;
$t0 = __loadI64($l6 + 208);
$l19 = $t0;
$t1 = __loadI64($l6 + 200);
$l20 = $t1;
$t2 = __loadI32($l6 + 192);
$l21 = $t2;
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l22 === $l20);
if ($t3) { break 2; }
F879::run(($l6 + 168) & 0xFFFFFFFF, ($l21 + (__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l22 = __add64($l22, 1);
$t4 = __loadI64($l6 + 184);
$l23 = $t4;
$t5 = __loadI64($l6 + 176);
$l24 = $t5;
$l25 = $l24;
$t6 = __loadI32($l6 + 168);
$l26 = $t6;
$l1 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t7 = ($l25 === 0);
if ($t7) { break 1; }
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
__storeI328($l6 + 896, 2);
__storeI328($l6 + 872, 0);
__storeI328($l6 + 920, 2);
__storeI328($l6 + 680, 0);
__storeI328($l6 + 760, 0);
__storeI328($l6 + 520, 0);
__storeI32($l6 + 928, 1097374);
__storeI64($l7 + 15, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
__storeI3216($l6 + 955, 1);
F1010::run(($l6 + 440) & 0xFFFFFFFF, $l1, $l2, ($l6 + 984) & 0xFFFFFFFF);
do {
do {
$t8 = __loadI328U($l6 + 440);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
F347::run($l26, $l24, $l23);
__copy($__bloodpdfEngineM, $l16, $l14, 72);
__storeI328($l6 + 680, 1);
__copy($__bloodpdfEngineM, $l18, ($l6 + 9) & 0xFFFFFFFF, 79);
break 2;
} while (false);
F1009::run(($l6 + 280) & 0xFFFFFFFF, $l1, $l2, ($l6 + 984) & 0xFFFFFFFF);
do {
$t10 = __loadI328U($l6 + 280);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
F347::run($l26, $l24, $l23);
__copy($__bloodpdfEngineM, $l16, $l13, 152);
__storeI328($l6 + 520, 1);
__copy($__bloodpdfEngineM, $l17, ($l6 + 9) & 0xFFFFFFFF, 159);
break 2;
} while (false);
F1008::run(($l6 + 216) & 0xFFFFFFFF, $l1, $l2, ($l6 + 984) & 0xFFFFFFFF);
$t12 = __loadI328U($l6 + 216);
$t13 = ($t12 === 0);
if ($t13) { break 3; }
F347::run($l26, $l24, $l23);
__copy($__bloodpdfEngineM, $l16, $l12, 56);
__storeI328($l6 + 760, 1);
__copy($__bloodpdfEngineM, $l15, ($l6 + 9) & 0xFFFFFFFF, 63);
} while (false);
$t14 = F74::run(($l6 + 960) & 0xFFFFFFFF, 440, 855218581);
__copy($__bloodpdfEngineM, $t14, ($l6 + 520) & 0xFFFFFFFF, 440);
continue 4;
} while (false);
F347::run($l26, $l24, $l23);
continue 3;
} while (false);
$l25 = __add64($l25, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
F1015::run(($l6 + 520) & 0xFFFFFFFF);
continue 1;
}
break;
}
} while (false);
F347::run($l21, $l20, $l19);
$t15 = __loadI64($l6 + 976);
__storeI64($l0 + 16, $t15);
$t16 = __loadI64($l6 + 968);
__storeI64($l0 + 8, $t16);
$t17 = __loadI64($l6 + 960);
__storeI64($l0, $t17);
$__bloodpdfEngineG0 = ($l6 + 1088) & 0xFFFFFFFF;
}
}
