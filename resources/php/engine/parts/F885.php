<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F885 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = ($l3 >= 128);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l1 + 264);
$t2 = __loadI32($l0 + 84);
$l4 = $t2;
$t3 = !__ltu64($l4, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 256);
$l5 = ($t4 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t5 = __loadI328U($l5 + 2852);
$t6 = (($t5 & 6) === 2);
if ($t6) { break 2; }
$l4 = 1;
$t7 = __loadI328U($l5 + 2896);
$t8 = F387::run($t7);
$t9 = $t8 & 1;
if ($t9) { break 3; }
$l4 = 1;
$t10 = __loadI328U($l5 + 2897);
$t11 = F387::run($t10);
$t12 = $t11 & 1;
if ($t12) { break 3; }
do {
$t13 = __loadI328U($l5 + 2901);
$t14 = $t13;
if ($t14) { break 1; }
do {
$t15 = __loadI328U($l0 + 102);
$t16 = ($t15 + 4294967295) & 0xFFFFFFFF;
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 1; } elseif ($t16 === 2) { break 2; } else { break 1; }
} while (false);
$t17 = __loadI64($l5 + 2248);
$l6 = $t17;
$t18 = __loadI64($l5 + 2240);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t18;
$t19 = __loadI64($l2 + 16);
$l6 = $t19;
$t20 = __loadI64($l2 + 8);
$l9 = (int)(($l6 < -6917529027641081856));
$t21 = ($l8 !== (($l9) ? ((__shru64($l6, 56)) & 31) : $t20));
if ($t21) { break 4; }
$l10 = ($l5 + 2232) & 0xFFFFFFFF;
do {
$t22 = (((int)(($l8 === 0))) === 0);
if ($t22) { break 1; }
$l2 = $l10;
break 2;
} while (false);
$t23 = __loadI32($l2);
$l9 = ($l9) ? $l2 : $t23;
$l2 = $l10;
$t24 = __loadI32($l5 + 2232);
$t25 = F20::run(($l7) ? $l10 : $t24, $l9, ($l8 & 0xFFFFFFFF));
$t26 = $t25;
if ($t26) { break 4; }
} while (false);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t27 = __loadI64($l0 + 40);
$l6 = __add64($t27, 1);
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t28 = ($l6 === 0);
if ($t28) { break 3; }
$l4 = 1;
$t29 = __loadI32($l0 + 32);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t30 = F885::run(($t29 + $l3) & 0xFFFFFFFF, $l1, $l2, $l5);
$t31 = $t30 & 1;
if ($t31) { break 4; }
continue 1;
}
} while (false);
F41::run(1489423291, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
