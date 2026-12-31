<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1150 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = 0;
$l11 = 1000000000;
$l12 = $l7 & 255;
$l13 = $l6 & 65535;
$l14 = (($l5 & 255) + 4294967295) & 0xFFFFFFFF;
$l15 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
do {
do {
do {
$t1 = !__ltu64($l3, $l4);
if ($t1) { break 1; }
$t2 = F1914::run($l2, $l3, $l4, ($l0 + 904) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 2; }
break 3;
} while (false);
do {
do {
do {
$t4 = $l14;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } else { break 4; }
} while (false);
$t5 = __loadI328U((($l0 + 1380) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 3; }
break 4;
} while (false);
$t7 = __loadI328U((($l0 + 1379) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 3; }
$t9 = __loadI328U((($l0 + 1380) & 0xFFFFFFFF));
$t10 = ($t9 === 0);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = __loadI328U((($l0 + 1379) & 0xFFFFFFFF));
$t12 = ($t11 !== 1);
if ($t12) { break 2; }
} while (false);
do {
$t13 = ($l8 === 0);
if ($t13) { break 1; }
$t14 = F183::run($l0, $l8);
$t15 = (($t14 & 65535) === 0);
if ($t15) { break 2; }
} while (false);
$t16 = __loadF64((($l0 + 1360) & 0xFFFFFFFF));
$l16 = __mul64(((__sat_u32(((\abs(($l9 - $t16))) * (10.0))))), 10000);
$t17 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
if ($t17) { break 4; }
$l6 = ($l16 & 0xFFFFFFFF);
$l7 = 0;
do {
$t18 = __loadI328U((($l0 + 1378) & 0xFFFFFFFF));
$l5 = $t18;
$t19 = ($l12 === $l5);
if ($t19) { break 1; }
$l7 = 5000;
do {
do {
do {
$t20 = ($l12 + 4294967295) & 0xFFFFFFFF;
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 2; } else { break 4; }
} while (false);
$t21 = ($l5 === 2);
if ($t21) { break 2; }
break 3;
} while (false);
$t22 = ($l5 !== 1);
if ($t22) { break 2; }
} while (false);
$l7 = 500;
} while (false);
$l6 = ($l7 + $l6) & 0xFFFFFFFF;
$t23 = __loadI3216U((($l0 + 1372) & 0xFFFFFFFF));
$l7 = ($l13 - $t23) & 0xFFFFFFFF;
$t24 = $l7;
$l7 = (__s32($l7) >> (31 & 31)) & 0xFFFFFFFF;
$l7 = ($l6 + ((($t24 ^ $l7) - $l7) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t25 = ($l7 < $l6);
if ($t25) { break 5; }
$t26 = ($l7 >= $l11);
if ($t26) { break 1; }
$t27 = __loadI32((($l0 + 1368) & 0xFFFFFFFF));
$l10 = $t27;
$l15 = 1;
$l11 = $l7;
$t28 = ($l7 === 0);
if ($t28) { break 3; }
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 1384) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$s0 = ($l10 << (32 & 63)) | ($l15 & 255);
return $s0;
} while (false);
F38::run(1657536825, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1657536825, 74);
throw new \RuntimeException('wasm trap: unreachable');
}
}
