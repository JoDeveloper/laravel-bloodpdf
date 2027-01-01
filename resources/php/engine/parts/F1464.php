<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1464 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l10 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l10 === 32);
if ($t0) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l11 = 0;
$l12 = 0;
$l13 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l11 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l14;
$l16 = $l11;
$t1 = ($l1 === $l16);
if ($t1) { break 2; }
$t2 = ($l7 === $l16);
if ($t2) { break 6; }
$l14 = ($l15 + 1) & 0xFFFFFFFF;
$l11 = __add64($l16, 1);
$t3 = __loadI328U((($l6 + $l15) & 0xFFFFFFFF));
$t4 = $t3;
if ($t4) { continue 1; }
break;
}
$t5 = !__ltu64($l16, $l5);
if ($t5) { break 6; }
$l14 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$t6 = __loadF64((($l0 + $l14) & 0xFFFFFFFF));
$l17 = $t6;
$l13 = $l13 + $l17;
$t7 = __loadI328U((($l4 + $l15) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { continue 2; }
$t9 = !__ltu64($l16, $l3);
if ($t9) { break 7; }
$t10 = __loadF64((($l2 + $l14) & 0xFFFFFFFF));
$t11 = (((int)(($t10 > ($l17 + (0.001))))) === 0);
if ($t11) { continue 2; }
$l12 = __add64($l12, 1);
continue 2;
} while (false);
break;
}
$l13 = $l8 - $l13;
$t12 = ($l13 <= (0.001));
if ($t12) { break 2; }
$t13 = ($l12 === 0);
if ($t13) { break 2; }
$l18 = __fdiv($l13, (__u64tof($l12)));
$l16 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ($l16 & 0xFFFFFFFF);
$l15 = ($l6 + $l20) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l21 = ($l20 << (3 & 31)) & 0xFFFFFFFF;
$l20 = ($l0 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + $l21) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l1 === $l16);
if ($t14) { break 2; }
$t15 = ($l7 === $l16);
if ($t15) { break 9; }
do {
do {
$t16 = __loadI328U($l15);
$t17 = $t16;
if ($t17) { break 1; }
$t18 = !__ltu64($l16, $l5);
if ($t18) { break 12; }
$t19 = __loadI328U($l14);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = !__ltu64($l16, $l3);
if ($t21) { break 13; }
$t22 = __loadF64($l21);
$l17 = $t22;
$t23 = __loadF64($l20);
$l13 = $t23;
$t24 = ($l17 > ($l13 + (0.001)));
if ($t24) { break 2; }
} while (false);
$l16 = __add64($l16, 1);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l16 = __add64($l16, 1);
$t25 = F157::run($l18, $l17 - $l13);
__storeF64($l20, $t25 + $l13);
$l19 = 1;
continue 2;
} while (false);
break;
}
$t26 = $l19 & 1;
if ($t26) { continue 1; }
break;
}
} while (false);
return;
} while (false);
F48::run(514771232, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 87);
throw new \RuntimeException('wasm trap: unreachable');
}
}
