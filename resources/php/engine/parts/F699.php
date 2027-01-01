<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F699 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = F70::run($l5);
$l5 = $t0;
__storeI32($l0 + 656, $l5);
__fill($__bloodpdfEngineM, ($l7 + 160) & 0xFFFFFFFF, 0, 232);
__storeI64($l7 + 176, 4607182418800017408);
__storeI64($l7 + 152, 4607182418800017408);
__fill($__bloodpdfEngineM, ($l7 + 392) & 0xFFFFFFFF, 0, 36);
__storeI328($l7 + 427, 1);
$t1 = __loadI32($l1 + 852);
__storeI32($l7 + 420, $t1);
$t2 = __loadI64($l4 + 8);
$l8 = $t2;
F97::run(($l7 + 128) & 0xFFFFFFFF, __add64((__mul64($l8, 48)), 64));
__fill($__bloodpdfEngineM, ($l7 + 64) & 0xFFFFFFFF, 0, 59);
$l0 = ($l1 + 280) & 0xFFFFFFFF;
$t3 = __loadI32($l4);
$l9 = (($l8 === 0)) ? 1298624 : $t3;
F1046::run($l0, ($l7 + 152) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, ($l7 + 64) & 0xFFFFFFFF, $l9, $l8, 0, $l8, $l2, $l3, 1298624, 0, 1298624, 0, 1298624, 0, 1298624, 0, 1298624, 0, $l6, 0, $l5);
F1047::run(0, 0, 0);
F1048::run(($l7 + 64) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
F661::run(($l7 + 64) & 0xFFFFFFFF);
F1049::run(($l7 + 32) & 0xFFFFFFFF, $l9, $l8, 0, $l8, $l2, $l3);
$t4 = __loadF64($l7 + 56);
$l3 = $t4;
$t5 = __loadF64($l7 + 48);
$l2 = $t5;
$t6 = __loadF64($l7 + 40);
$l10 = $t6;
$t7 = __loadF64($l7 + 32);
$l11 = $t7;
F455::run($l4, 0);
F97::run(($l7 + 8) & 0xFFFFFFFF, 256);
F1050::run(($l7 + 8) & 0xFFFFFFFF, $l11, $l10, $l2, $l3);
F98::run(($l7 + 8) & 0xFFFFFFFF, 1091950, 12);
F1051::run($l0, ($l7 + 8) & 0xFFFFFFFF, 1298624, 0, 1298624, 0, 1298624, 0, 1298624, 0, ($l7 + 152) & 0xFFFFFFFF);
F1052::run(($l7 + 152) & 0xFFFFFFFF);
$t8 = __loadI64($l7 + 144);
$l8 = $t8;
$t9 = __loadI32($l7 + 8);
$l5 = $t9;
$t10 = __loadI64($l7 + 16);
$l12 = $t10;
$t11 = __loadI32($l7 + 128);
$l9 = $t11;
$t12 = __loadI64($l7 + 136);
$l13 = $t12;
$t13 = F1053::run($l0, (($l12 === 0)) ? 1298624 : $l5, $l12, (($l13 === 0)) ? 1298624 : $l9, $l13, $l6);
$l4 = $t13;
do {
$t14 = ($l8 === 0);
if ($t14) { break 1; }
F85::run($l9);
} while (false);
do {
$t15 = __loadI64($l7 + 24);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
F85::run($l5);
} while (false);
$t17 = __loadI32($l1 + 176);
$l6 = $t17;
$t18 = F74::run(($l1 + 168) & 0xFFFFFFFF, 4, 3317547971);
__storeI32($t18, $l4);
F1054::run($l1);
$__bloodpdfEngineG0 = ($l7 + 432) & 0xFFFFFFFF;
return $l6;
}
}
