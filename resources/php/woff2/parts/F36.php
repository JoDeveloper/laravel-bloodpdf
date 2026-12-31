<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F36 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l5 > 120);
if ($t0) { break 1; }
$l5 = __mul32($l5, 3);
$t1 = __loadI328U($l5 + 1052464);
$l6 = $t1;
$l7 = (208 - $l6) & 0xFFFFFFFF;
$l8 = (($l7 > 1)) ? $l7 : 1;
$l9 = ($l5 + 1052464) & 0xFFFFFFFF;
$l10 = ($l6 + 1052844) & 0xFFFFFFFF;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t2 = __loadI328U((($l10 + $l5) & 0xFFFFFFFF));
$l6 = $t2;
$t3 = $l6;
if ($t3) { break 1; }
$t4 = __loadI328U($l9 + 1);
$l7 = $t4;
$l6 = (($l7 < 12)) ? 0 : (($l7 + 4294967285) & 0xFFFFFFFF);
$l8 = ((__s32($l6) < __s32($l4))) ? $l6 : $l4;
$t5 = ($l3 < $l8);
if ($t5) { break 5; }
do {
$l10 = ($l4 - ((((($l7 < 10)) ? $l7 : 0) + $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = (__s32($l10) >= __s32(1));
if ($t6) { break 1; }
$l6 = $l5;
break 11;
} while (false);
$l6 = ($l10 + $l5) & 0xFFFFFFFF;
$t7 = ($l6 > $l1);
if ($t7) { break 6; }
$l4 = ($l3 - $l8) & 0xFFFFFFFF;
$t8 = ($l10 > $l4);
if ($t8) { break 7; }
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
$l5 = ($l0 + $l5) & 0xFFFFFFFF;
$t9 = (($l10 & 2147483644) === 4);
if ($t9) { break 8; }
$l4 = ($l10 + 4294967288) & 0xFFFFFFFF;
$t10 = ($l4 < 9);
if ($t10) { break 9; }
do {
$t11 = ((($l10 + 4294967279) & 0xFFFFFFFF) < 16);
if ($t11) { break 1; }
$t12 = ($l10 === 0);
if ($t12) { break 11; }
__copy($__bloodpdfWoff2M, $l5, $l8, $l10);
break 11;
} while (false);
$t13 = __loadI64($l8 + 8);
__storeI64($l5 + 8, $t13);
$t14 = __loadI64($l8);
__storeI64($l5, $t14);
$l4 = ($l10 + 4294967280) & 0xFFFFFFFF;
$l5 = ($l5 + $l4) & 0xFFFFFFFF;
$l8 = ($l8 + $l4) & 0xFFFFFFFF;
$t15 = __loadI64($l8);
__storeI64($l5, $t15);
$t16 = __loadI64($l8 + 8);
__storeI64($l5 + 8, $t16);
break 10;
} while (false);
$t17 = ($l1 === $l5);
if ($t17) { break 2; }
__storeI328((($l0 + $l5) & 0xFFFFFFFF), $l6);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t18 = ($l8 !== $l5);
if ($t18) { continue 1; }
break;
}
F37::run($l8, $l7, 1053052);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l1, $l1, 1053180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l5, 121, 1052828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l8, $l3, $l3, 1053068);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l5, $l6, $l1, 1053084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l10, $l4, 1053100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = __loadI32($l8);
__storeI32($l5, $t19);
$l4 = ($l10 + 4294967292) & 0xFFFFFFFF;
$t20 = __loadI32((($l8 + $l4) & 0xFFFFFFFF));
__storeI32((($l5 + $l4) & 0xFFFFFFFF), $t20);
break 2;
} while (false);
$t21 = __loadI64($l8);
__storeI64($l5, $t21);
$t22 = __loadI64((($l8 + $l4) & 0xFFFFFFFF));
__storeI64((($l5 + $l4) & 0xFFFFFFFF), $t22);
} while (false);
do {
do {
do {
do {
$l5 = ($l6 - $l10) & 0xFFFFFFFF;
$t23 = ($l1 < $l5);
if ($t23) { break 1; }
$l4 = ($l0 + $l5) & 0xFFFFFFFF;
$l8 = ($l1 - $l5) & 0xFFFFFFFF;
do {
$t24 = ($l7 + 4294967286) & 0xFFFFFFFF;
if ($t24 === 0) { break 3; } elseif ($t24 === 1) { break 1; } else { break 5; }
} while (false);
$t25 = (__s32($l10) < __s32(1));
if ($t25) { break 4; }
$l5 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t26 = ($l8 < $l5);
if ($t26) { break 4; }
$t27 = F38::run(($l4 + $l5) & 0xFFFFFFFF, ($l8 - $l5) & 0xFFFFFFFF);
$l7 = $t27;
$l5 = ($l7 + $l5) & 0xFFFFFFFF;
$l10 = ($l10 - $l7) & 0xFFFFFFFF;
$t28 = (__s32($l10) > __s32(0));
if ($t28) { continue 1; }
break 5;
}
} while (false);
F23::run($l5, $l1, $l1, 1053116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = F38::run($l4, $l8);
break 2;
} while (false);
F23::run($l5, $l8, $l8, 1053132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = (($l6 < $l1)) ? $l6 : $l1;
$t30 = __loadI328U($l9 + 2);
$l8 = $t30;
$l5 = ($l8 + 1052844) & 0xFFFFFFFF;
$l4 = (208 - $l8) & 0xFFFFFFFF;
$l9 = (($l4 > 1)) ? $l4 : 1;
$l8 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t31 = __loadI328U($l5);
$l7 = $t31;
$t32 = ($l7 === 0);
if ($t32) { break 3; }
$t33 = ($l1 === $l10);
if ($t33) { break 2; }
__storeI328((($l0 + $l6) & 0xFFFFFFFF), $l7);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t34 = $l8;
if ($t34) { continue 1; }
break;
}
F37::run($l9, $l4, 1053148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l6, $l1, 1053164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l6;
}
}
