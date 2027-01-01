<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F237 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
$t2 = F186::run($l1);
$l3 = $t2;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l4 = (__ltu64($l3, 64)) ? $l3 : 64;
$l5 = __u64tof((__add64($l4, -1)));
$l6 = (int)(($l3 === 1));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l3);
if ($t4) { break 2; }
$l7 = 0.0;
do {
$t5 = $l6;
if ($t5) { break 1; }
$l7 = __fdiv((__u64tof($l3)), $l5);
} while (false);
F195::run(($l2 + 96) & 0xFFFFFFFF, $l1, $l3);
do {
do {
do {
$t6 = __loadI328U($l2 + 96);
$l8 = $t6;
$t7 = ($l8 !== 5);
if ($t7) { break 1; }
F184::run(($l2 + 336) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1233376);
$t8 = F236::run(($l2 + 336) & 0xFFFFFFFF, $l7);
$l9 = $t8;
do {
$t9 = __loadI328U($l2 + 336);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F180::run(($l2 + 336) & 0xFFFFFFFF);
} while (false);
F184::run(($l2 + 280) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1245240);
F191::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF, 1088413, 0, 7, 0);
$t11 = __loadI64($l2 + 88);
$l10 = $t11;
__storeI64($l2 + 272, $l10);
$t12 = __loadI64($l2 + 80);
__storeI64($l2 + 264, $t12);
$t13 = __loadI64($l2 + 72);
__storeI64($l2 + 256, $t13);
do {
$t14 = __loadI328U($l2 + 280);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F180::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
F192::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 64);
$l11 = $t16;
__storeI64($l2 + 456, $l11);
$t17 = __loadI64($l2 + 56);
__storeI64($l2 + 448, $t17);
$t18 = __loadI64($l2 + 48);
__storeI64($l2 + 440, $t18);
do {
$t19 = ($l10 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
F184::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1233952);
$t20 = F236::run(($l2 + 200) & 0xFFFFFFFF, 1.0);
$l7 = $t20;
do {
$t21 = __loadI328U($l2 + 200);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F180::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 432, 0);
__storeI64($l2 + 424, 14);
__storeI32($l2 + 420, 0);
__storeI32($l2 + 416, 1090405);
F210::run(($l2 + 24) & 0xFFFFFFFF, $l9);
$t23 = __loadI64($l2 + 40);
$l10 = $t23;
__storeI64($l2 + 192, $l10);
$t24 = __loadI64($l2 + 32);
__storeI64($l2 + 184, $t24);
$t25 = __loadI64($l2 + 24);
__storeI64($l2 + 176, $t25);
F193::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
do {
$t26 = ($l10 < 1);
if ($t26) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 416) & 0xFFFFFFFF, 1090477, 14, 58723347);
F193::run(($l2 + 440) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
do {
$t27 = ($l11 < 1);
if ($t27) { break 1; }
F64::run(($l2 + 440) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 416) & 0xFFFFFFFF, 1091174, 1, 58723347);
F189::run($l0, ($l2 + 416) & 0xFFFFFFFF);
do {
$t28 = __loadI64($l2 + 432);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l2 + 416) & 0xFFFFFFFF);
} while (false);
do {
$t30 = (((int)(($l7 < (0.9999)))) === 0);
if ($t30) { break 1; }
__storeI64($l2 + 408, 0);
__storeI64($l2 + 400, 15);
__storeI32($l2 + 396, 0);
__storeI32($l2 + 392, 1090143);
F210::run($l2, $l7);
$t31 = __loadI64($l2 + 16);
$l10 = $t31;
__storeI64($l2 + 168, $l10);
$t32 = __loadI64($l2 + 8);
__storeI64($l2 + 160, $t32);
$t33 = __loadI64($l2);
__storeI64($l2 + 152, $t33);
F193::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
do {
$t34 = ($l10 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 392) & 0xFFFFFFFF, 1091174, 1, 58723347);
F189::run($l0, ($l2 + 392) & 0xFFFFFFFF);
$t35 = __loadI64($l2 + 408);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1244808);
break 2;
} while (false);
$t37 = ($l8 < 2);
if ($t37) { break 2; }
} while (false);
F180::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 464) & 0xFFFFFFFF;
}
}
