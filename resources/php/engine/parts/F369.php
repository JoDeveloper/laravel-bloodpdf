<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F369 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = ($l5 > 127);
if ($t0) { break 1; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === $l1);
if ($t1) { break 2; }
do {
$t2 = __loadI64($l2 + 264);
$l8 = ($l0 + (__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t3 = __loadI32($l8 + 84);
$l5 = $t3;
$t4 = !__ltu64($l5, $t2);
if ($t4) { break 1; }
$l9 = 1;
$t5 = __loadI32($l2 + 256);
$l5 = ($t5 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t6 = __loadF64($l5 + 2616);
$t7 = ($t6 < (0.999));
if ($t7) { break 4; }
$t8 = __loadI328U($l5 + 2860);
$t9 = $t8;
if ($t9) { break 4; }
$t10 = __loadI328U($l5 + 2924);
$t11 = $t10;
if ($t11) { break 4; }
$t12 = __loadI64((($l5 + 1832) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 4; }
$l9 = 1;
$t14 = F1800::run($l5);
$t15 = $t14 & 1;
if ($t15) { break 4; }
do {
$t16 = __loadI32($l8 + 92);
$l5 = $t16;
$t17 = ($l5 === 4294967295);
if ($t17) { break 1; }
$t18 = !__ltu64($l5, $l4);
if ($t18) { break 1; }
$l5 = ($l3 + (__mul32($l5, 672))) & 0xFFFFFFFF;
$t19 = __loadI64((($l5 + 248) & 0xFFFFFFFF));
$l10 = $t19;
$t20 = ($l10 === 0);
if ($t20) { break 1; }
$t21 = __loadI32($l5 + 240);
$l5 = $t21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l10 === 0);
if ($t22) { break 2; }
do {
do {
$t23 = __loadI328U($l5);
$l11 = $t23;
$t24 = ($l11 === 22);
if ($t24) { break 1; }
$t25 = ($l11 + 4294967291) & 0xFFFFFFFF;
if ($t25 === 0) { break 8; } elseif ($t25 === 1) { break 2; } elseif ($t25 === 2) { break 2; } elseif ($t25 === 3) { break 2; } elseif ($t25 === 4) { break 8; } else { break 2; }
} while (false);
$t26 = __loadI328U((($l5 + 328) & 0xFFFFFFFF));
$t27 = $t26;
if ($t27) { break 7; }
$t28 = __loadI328U((($l5 + 8) & 0xFFFFFFFF));
$t29 = $t28;
if ($t29) { break 7; }
$t30 = __loadI328U((($l5 + 408) & 0xFFFFFFFF));
$t31 = $t30;
if ($t31) { break 7; }
$t32 = __loadI328U((($l5 + 168) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 7; }
} while (false);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = __add64($l7, 1);
$t34 = __loadI64((($l8 + 40) & 0xFFFFFFFF));
$l10 = $t34;
$t35 = ($l10 === 0);
if ($t35) { continue 2; }
$l9 = 1;
$t36 = __loadI32($l8 + 32);
$t37 = F369::run($t36, $l10, $l2, $l3, $l4, $l6);
$t38 = $t37 & 1;
if ($t38) { break 4; }
continue 2;
} while (false);
break;
}
F41::run(988035265, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
} while (false);
return $l9;
}
}
