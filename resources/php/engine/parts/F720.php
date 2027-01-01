<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F720 {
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
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l1 + 264);
$t2 = __loadI32($l0 + 84);
$l4 = $t2;
$t3 = !__ltu64($l4, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 256);
$l5 = ($t4 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t5 = __loadI328U($l5 + 3036);
$t6 = (($t5 & 6) === 2);
if ($t6) { break 2; }
$l4 = 1;
$t7 = F569::run($l0, $l1);
$t8 = $t7 & 1;
if ($t8) { break 2; }
$t9 = __loadI328U($l5 + 3082);
$t10 = F419::run($t9);
$t11 = $t10 & 1;
if ($t11) { break 3; }
$l4 = 1;
$t12 = __loadI328U($l5 + 3083);
$t13 = F419::run($t12);
$t14 = $t13 & 1;
if ($t14) { break 3; }
do {
$t15 = __loadI328U($l5 + 3087);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = __loadI328U($l0 + 102);
$t18 = ($t17 + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } else { break 1; }
} while (false);
$t19 = __loadI64($l5 + 2352);
$l6 = $t19;
$t20 = __loadI64($l5 + 2344);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t20;
$t21 = __loadI64($l2 + 16);
$l6 = $t21;
$t22 = __loadI64($l2 + 8);
$l9 = (int)(($l6 < -6917529027641081856));
$t23 = ($l8 !== (($l9) ? ((__shru64($l6, 56)) & 31) : $t22));
if ($t23) { break 4; }
$l10 = ($l5 + 2336) & 0xFFFFFFFF;
do {
$t24 = (((int)(($l8 === 0))) === 0);
if ($t24) { break 1; }
$l2 = $l10;
break 2;
} while (false);
$t25 = __loadI32($l2);
$l9 = ($l9) ? $l2 : $t25;
$l2 = $l10;
$t26 = __loadI32($l5 + 2336);
$t27 = F21::run(($l7) ? $l10 : $t26, $l9, ($l8 & 0xFFFFFFFF));
$t28 = $t27;
if ($t28) { break 4; }
} while (false);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t29 = __loadI64($l0 + 40);
$l6 = __add64($t29, 1);
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t30 = ($l6 === 0);
if ($t30) { break 3; }
$l4 = 1;
$t31 = __loadI32($l0 + 32);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t32 = F720::run(($t31 + $l3) & 0xFFFFFFFF, $l1, $l2, $l5);
$t33 = $t32 & 1;
if ($t33) { break 4; }
continue 1;
}
} while (false);
F48::run(1489423291, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
