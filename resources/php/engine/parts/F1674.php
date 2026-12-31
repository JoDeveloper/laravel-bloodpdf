<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1674 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadF64($l3 + 16);
$l6 = $t0;
$t1 = F934::run($l4, $l6);
$l7 = $t1;
$t2 = __loadF64($l3);
$l8 = $t2;
$t3 = __loadF64($l3 + 24);
$l9 = $t3;
$t4 = F934::run(($l4 + 24) & 0xFFFFFFFF, $l9);
$l10 = $t4;
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 4607182418800017408);
__storeI64($l5 + 160, 0);
$l11 = $l7 + $l8;
__storeF64($l5 + 176, $l11);
__storeI64($l5 + 168, 4607182418800017408);
$t5 = __loadF64($l3 + 8);
$l12 = $l10 + $t5;
__storeF64($l5 + 184, $l12);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
$t7 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l7 = $t7;
do {
do {
do {
do {
do {
do {
do {
$t8 = __loadI328U($l1);
$t9 = $t8;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 4; } elseif ($t9 === 4) { break 5; } elseif ($t9 === 5) { break 6; } elseif ($t9 === 6) { break 7; } else { break 1; }
} while (false);
$t10 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$t11 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l10 = $t10 + ($l9 * (__fdiv($t11, (100.0))));
$t12 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l13 = $l7 + ($l6 * (__fdiv($t12, (100.0))));
$l8 = 1.0;
$l14 = 0.0;
$l15 = 0.0;
$l7 = 1.0;
break 10;
} while (false);
$t13 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l8 = $t13;
$l14 = 0.0;
$l15 = 0.0;
$l13 = 0.0;
$l10 = 0.0;
break 9;
} while (false);
$l7 = $l7 * (0.017453292519943295);
$t14 = F1031::run($l7);
$l8 = $t14;
$t15 = F1032::run($l7);
$l14 = $t15;
$l15 = -$l14;
$l13 = 0.0;
$l10 = 0.0;
$l7 = $l8;
break 8;
} while (false);
$l8 = 1.0;
$l13 = 0.0;
$t16 = F1675::run($l7 * (0.017453292519943295));
$l15 = $t16;
$t17 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$t18 = F1675::run($t17 * (0.017453292519943295));
$l14 = $t18;
break 6;
} while (false);
$l8 = 1.0;
$l14 = 0.0;
$t19 = F1675::run($l7 * (0.017453292519943295));
$l15 = $t19;
break 4;
} while (false);
$l8 = 1.0;
$l15 = 0.0;
$t20 = F1675::run($l7 * (0.017453292519943295));
$l14 = $t20;
break 3;
} while (false);
$t21 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l10 = $t21;
$t22 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l13 = $t22;
$t23 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l8 = $t23;
$t24 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l15 = $t24;
$t25 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l14 = $t25;
break 4;
} while (false);
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, 4607182418800017408);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 72, 4607182418800017408);
__storeF64($l5 + 88, -$l12);
__storeF64($l5 + 80, -$l11);
F1020::run($l0, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
return;
} while (false);
$l13 = 0.0;
} while (false);
$l10 = 0.0;
$l7 = 1.0;
} while (false);
__storeF64($l5 + 136, $l10);
__storeF64($l5 + 128, $l13);
__storeF64($l5 + 120, $l8);
__storeF64($l5 + 112, $l15);
__storeF64($l5 + 104, $l14);
__storeF64($l5 + 96, $l7);
F1020::run($l5, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 144) & 0xFFFFFFFF, $l5, 48);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
}
}
