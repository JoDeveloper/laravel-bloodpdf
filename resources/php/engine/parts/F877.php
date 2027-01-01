<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F877 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F873::run($l0, $l1);
F65::run(($l4 + 24) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l4 + 40);
$l5 = $t0;
__storeI64($l4 + 144, $l5);
$t1 = __loadI64($l4 + 32);
__storeI64($l4 + 136, $t1);
$t2 = __loadI64($l4 + 24);
__storeI64($l4 + 128, $t2);
F829::run($l4, ($l4 + 128) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 16);
$l6 = $t3;
__storeI64($l4 + 168, $l6);
$t4 = __loadI64($l4 + 8);
__storeI64($l4 + 160, $t4);
$t5 = __loadI64($l4);
__storeI64($l4 + 152, $t5);
do {
$t6 = ($l5 < 1);
if ($t6) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t7 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1218528);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = ($l6 < 1);
if ($t9) { break 2; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$t10 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1246304);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$l7 = 1;
$t12 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235488);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$l7 = 1;
$t14 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235344);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$l7 = 1;
$t16 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235248);
$t17 = $t16 & 1;
if ($t17) { break 1; }
$l7 = 1;
$t18 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235824);
$t19 = $t18 & 1;
if ($t19) { break 1; }
$l7 = 1;
$t20 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235176);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$l7 = 1;
$t22 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235536);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F344::run(($l4 + 152) & 0xFFFFFFFF, 1235728);
$l7 = $t24;
} while (false);
do {
$t25 = ($l6 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$t26 = (($l7 & 1) === 0);
if ($t26) { break 2; }
} while (false);
$l7 = ($l4 + 72) & 0xFFFFFFFF;
$t27 = __loadI64($l1 + 16);
$l5 = $t27;
__storeI64($l4 + 64, $l5);
$t28 = __loadI64($l1 + 8);
__storeI64($l4 + 56, $t28);
$t29 = __loadI64($l1);
__storeI64($l4 + 48, $t29);
do {
do {
$t30 = ($l5 > 0);
if ($t30) { break 1; }
$t31 = ($l5 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI64($l2 + 16);
__storeI64($l7 + 16, $t32);
$t33 = __loadI64($l2 + 8);
__storeI64($l7 + 8, $t33);
$t34 = __loadI64($l2);
__storeI64($l7, $t34);
do {
do {
$t35 = __loadI64($l4 + 88);
$l5 = $t35;
$t36 = ($l5 > 0);
if ($t36) { break 1; }
$t37 = ($l5 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run($l7);
} while (false);
$t38 = __loadF64($l3 + 72);
__storeF64($l4 + 120, $t38);
$t39 = __loadF64($l3 + 64);
__storeF64($l4 + 112, $t39);
$t40 = __loadF64($l3 + 40);
__storeF64($l4 + 104, $t40);
$t41 = __loadF64($l3 + 8);
__storeF64($l4 + 96, $t41);
$t42 = F74::run($l0, 80, 740776325);
__copy($__bloodpdfEngineM, $t42, ($l4 + 48) & 0xFFFFFFFF, 80);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
