<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F915 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
$l7 = __add64($l2, 4);
$t0 = __ltu64($l3, $l7);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l7);
if ($t1) { break 1; }
do {
do {
do {
$t2 = F259::run($l0, $l1, $l2);
$t3 = (($t2 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 4; }
} while (false);
$l8 = __add64($l2, 6);
$t4 = __ltu64($l3, $l8);
if ($t4) { break 3; }
$t5 = __ltu64($l1, $l8);
if ($t5) { break 3; }
$t6 = F259::run($l0, $l1, __add64($l2, 2));
$l9 = $t6;
$t7 = F259::run($l0, $l1, $l7);
$l10 = $t7;
$t8 = (($l4 & 65535) < ($l9 & 65535));
if ($t8) { break 3; }
$l9 = ($l4 - $l9) & 0xFFFFFFFF;
$t9 = (($l9 & 65535) >= ($l10 & 65535));
if ($t9) { break 3; }
$l7 = __add64((($l9 & 65535) << (1 & 63)), $l8);
$l2 = __add64($l7, 2);
$t10 = __ltu64($l3, $l2);
if ($t10) { break 3; }
$t11 = !__ltu64($l1, $l2);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = F259::run($l0, $l1, __add64($l2, 2));
$l8 = $t12 & 65535;
$l2 = __add64((__mul64($l8, 6)), $l7);
$t13 = __ltu64($l3, $l2);
if ($t13) { break 2; }
$t14 = __ltu64($l1, $l2);
if ($t14) { break 2; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = !__ltu64($l3, $l8);
if ($t15) { break 3; }
$l11 = __add64((__shru64((__sub64($l8, $l3)), 1)), $l3);
F20::run($l5, $l11, 0, 6, 0);
do {
do {
do {
do {
$t16 = __loadI64($l5 + 8);
$t17 = (((int)(($t16 === 0))) === 0);
if ($t17) { break 1; }
$t18 = __loadI64($l5);
$l2 = __add64($l7, $t18);
$t19 = __ltu64($l2, $l7);
if ($t19) { break 2; }
$t20 = F259::run($l0, $l1, $l2);
$l9 = $t20;
$l12 = __add64($l2, 2);
$t21 = __ltu64($l12, $l2);
if ($t21) { break 3; }
$t22 = F259::run($l0, $l1, $l12);
$l10 = $t22;
do {
$l13 = $l4 & 65535;
$t23 = ($l13 >= ($l9 & 65535));
if ($t23) { break 1; }
$l8 = $l11;
continue 6;
} while (false);
$t24 = ($l13 > ($l10 & 65535));
if ($t24) { break 4; }
$l7 = __add64($l2, 4);
$t25 = !__ltu64($l7, $l2);
if ($t25) { break 6; }
F45::run(234056085, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(234056085, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(234056085, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(234056085, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __add64($l11, 1);
continue 1;
}
} while (false);
$t26 = F259::run($l0, $l1, $l7);
$l6 = $t26;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
}
}
