<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F517 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$l6 = 0.0;
$t3 = __loadI32($l1 + 256);
$l7 = ($t3 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 2352) & 0xFFFFFFFF));
$l8 = $t4;
$t5 = __loadI64((($l7 + 2344) & 0xFFFFFFFF));
$t6 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t5) !== 0);
if ($t6) { break 3; }
$t7 = __loadI328U($l7 + 3036);
$t8 = ($t7 === 3);
if ($t8) { break 3; }
$l6 = 0.0;
do {
do {
do {
$t9 = __loadI328U($l0 + 102);
$l5 = $t9;
$t10 = ($l5 + 4294967293) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 2; } elseif ($t10 === 4) { break 3; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 3; } elseif ($t10 === 7) { break 3; } else { break 2; }
} while (false);
$t11 = __loadI32($l1 + 3080);
$t12 = __loadI64($l1 + 3088);
$l8 = $t12;
F413::run($l4, $l0, ($l1 + 2000) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $t11, $l8);
$t13 = __loadF64($l4);
$t14 = __loadF64($l4 + 16);
$l6 = $t13 + $t14;
break 2;
} while (false);
$t15 = __loadF64($l0);
$t16 = __loadF64($l0 + 16);
$l6 = $t15 + $t16;
} while (false);
$t17 = ($l2 > 255);
if ($t17) { break 2; }
$t18 = __loadI328U($l7 + 3039);
$t19 = $t18;
if ($t19) { break 2; }
do {
do {
$t20 = ($l5 === 11);
if ($t20) { break 1; }
$t21 = $l5;
if ($t21) { break 2; }
} while (false);
$l5 = ($l1 + 1752) & 0xFFFFFFFF;
$t22 = __loadI6416U($l0 + 100);
$l9 = $t22;
$t23 = __loadI6432U($l0 + 96);
$l8 = $t23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l9 === 0);
if ($t24) { break 2; }
$t25 = F519::run($l5, $l8);
$l10 = $t25;
$t26 = F131::run($l5, $l8);
$l11 = $t26;
$l9 = __add64($l9, -1);
$l8 = __add64($l8, 1);
$t27 = F152::run($l6, $l10 + $l11);
$l6 = $t27;
continue 1;
}
} while (false);
$l12 = ($l2 + 1) & 0xFFFFFFFF;
$t28 = __loadI64($l0 + 40);
$l13 = $t28;
$l8 = 0;
$l3 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __mul32((($l8 & 0xFFFFFFFF)), 104);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l8;
$t29 = ($l13 === $l9);
if ($t29) { break 6; }
$t30 = __loadI32($l0 + 32);
$l2 = $t30;
$t31 = ($l3 === 0);
if ($t31) { break 2; }
$l8 = __add64($l9, 1);
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t32 = __loadI328U((($l2 + 103) & 0xFFFFFFFF));
$t33 = $t32 & 16;
if ($t33) { continue 1; }
break;
}
$l8 = __add64($l9, 1);
break 2;
} while (false);
$l8 = __add64($l9, 1);
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
} while (false);
$t34 = F517::run($l2, $l1, $l12, 0);
$t35 = F152::run($l6, $t34);
$l6 = $t35;
continue 1;
}
} while (false);
F48::run(11045740, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = F170::run($l7);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 1; }
$t38 = __loadF64($l0 + 16);
$l11 = $t38;
$t39 = (((int)(($l11 > (0.0)))) === 0);
if ($t39) { break 1; }
F520::run($l4, $l7, $l0);
$t40 = __loadF64($l4 + 32);
$l10 = $t40;
$t41 = __loadF64($l0);
$l14 = $t41;
$t42 = __loadF64($l4);
$l15 = $t42;
$l16 = $l14 * $l15;
$t43 = __loadF64($l0 + 8);
$l17 = $t43;
$t44 = __loadF64($l4 + 16);
$l18 = $t44;
$l19 = $l17 * $l18;
$t45 = F152::run($l11 + $l14, $l6);
$l6 = $t45 * $l15;
$t46 = F152::run($l10 + ($l16 + $l19), $l10 + ($l6 + $l19));
$t47 = __loadF64($l0 + 24);
$l11 = ($l17 + $t47) * $l18;
$t48 = F152::run($l10 + ($l16 + $l11), $l10 + ($l6 + $l11));
$t49 = F152::run($t46, $t48);
$l6 = $t49;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l6;
}
}
