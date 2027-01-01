<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F273 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
$l8 = __add64($l3, 4);
$t0 = __ltu64($l8, $l3);
if ($t0) { break 1; }
$l9 = 0;
$l10 = 65535;
do {
$t1 = __ltu64($l4, $l8);
if ($t1) { break 1; }
$t2 = __ltu64($l2, $l8);
if ($t2) { break 1; }
$t3 = F259::run($l1, $l2, $l3);
$l11 = $t3;
$l10 = 65535;
$l12 = __add64($l3, 2);
$t4 = F259::run($l1, $l2, $l12);
$l13 = $t4;
$t5 = (($l13 & 65535) === 0);
if ($t5) { break 1; }
$l14 = $l13 & 65535;
$l10 = 65535;
do {
do {
$t6 = (($l11 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 3; }
} while (false);
$l15 = $l14 << (1 & 63);
$l3 = __add64($l15, $l8);
$t7 = __ltu64($l4, $l3);
if ($t7) { break 2; }
$t8 = __ltu64($l2, $l3);
if ($t8) { break 2; }
$t9 = F259::run($l1, $l2, $l8);
$l10 = $t9;
$t10 = F259::run($l1, $l2, __add64($l12, $l15));
$l9 = $t10;
$t11 = ($l5 === 0);
if ($t11) { break 2; }
$t12 = ($l7 === 0);
if ($t12) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l14 === 0);
if ($t13) { break 3; }
do {
$t14 = F259::run($l1, $l2, $l8);
$l11 = $t14;
$t15 = !__ltu64(($l11 & 65535), $l7);
if ($t15) { break 1; }
$l11 = ($l6 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = __loadI64($l11);
__storeI64($l11, $t16 | $l5);
} while (false);
$l14 = __add64($l14, -1);
$l8 = __add64($l8, 2);
continue 1;
}
} while (false);
$l15 = __mul64($l14, 6);
$l12 = __add64($l15, $l8);
$t17 = __ltu64($l4, $l12);
if ($t17) { break 1; }
$t18 = __ltu64($l2, $l12);
if ($t18) { break 1; }
$t19 = F259::run($l1, $l2, $l8);
$l10 = $t19;
$t20 = F259::run($l1, $l2, __add64($l3, $l15));
$l9 = $t20;
$t21 = ($l5 === 0);
if ($t21) { break 1; }
$t22 = ($l7 === 0);
if ($t22) { break 1; }
$l15 = __add64($l3, 6);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l4 === $l14);
if ($t23) { break 2; }
$l3 = __mul64($l4, 6);
$t24 = F259::run($l1, $l2, __add64($l3, $l8));
$l11 = $t24;
$t25 = F259::run($l1, $l2, __add64($l3, $l15));
$l3 = $t25 & 65535;
$l3 = (__ltu64($l3, $l7)) ? (__add64($l3, 1)) : $l7;
$l12 = __sub64($l3, ($l11 & 65535));
$l3 = (__ltu64($l3, $l12)) ? 0 : $l12;
$l11 = ($l6 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l3 === 0);
if ($t26) { break 2; }
$t27 = __loadI64($l11);
__storeI64($l11, $t27 | $l5);
$l3 = __add64($l3, -1);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
__storeI3216($l0 + 2, $l9);
__storeI3216($l0, $l10);
return;
} while (false);
F45::run(1261920036, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
