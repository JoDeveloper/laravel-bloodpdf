<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1190 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l20 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l20;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l5, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l21 = ($t2 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
do {
$t3 = (($l11 & 255) !== 1);
if ($t3) { break 1; }
$t4 = __loadI328U((($l21 + 3035) & 0xFFFFFFFF));
$t5 = ($t4 !== 14);
if ($t5) { break 4; }
$t6 = F152::run($l12, $l10);
$l12 = $t6;
break 4;
} while (false);
F1187::run(($l20 + 8) & 0xFFFFFFFF, $l21, $l10, $l13, $l14);
$t7 = __loadI64($l20 + 8);
$t8 = ($t7 === 1);
if ($t8) { break 2; }
$t9 = __loadF64($l6);
$t10 = __loadF64($l6 + 16);
$t11 = __loadF64($l7);
$t12 = __loadF64($l7 + 16);
$t13 = F1042::run($l21, $l10, $l13, $t9, $t10, $t11, $t12);
$l12 = $t13;
break 3;
} while (false);
F48::run(1114906827, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = __loadI328U((($l21 + 3037) & 0xFFFFFFFF));
$t15 = __loadI64($l20 + 16);
$t16 = __loadF64($l6);
$l12 = $t16;
$t17 = __loadF64($l6 + 16);
$l10 = $t17;
$t18 = __loadF64($l7);
$l22 = $t18;
$t19 = __loadF64($l7 + 16);
$l23 = $t19;
$t20 = F1117::run($t14, \unpack('e', \pack('q', $t15))[1], $l12, $l10, $l22, $l23);
$t21 = F1042::run($l21, $t20, $l13, $l12, $l10, $l22, $l23);
$l12 = $t21;
} while (false);
$l21 = 103;
$t22 = __loadI64($l19 + 8);
$l24 = $t22;
$l25 = $l24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l24 === 0);
if ($t23) { break 2; }
$t24 = __loadI32($l19);
$l11 = $t24;
$t25 = __loadI328U((($l11 + $l21) & 0xFFFFFFFF));
$l26 = $t25 | 64;
do {
$t26 = __loadI64($l19 + 16);
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
__storeI64($l20 + 40, 0);
__storeI64($l20 + 32, $l25);
__storeI32($l20 + 28, 0);
__storeI32($l20 + 24, $l11);
F477::run(($l20 + 24) & 0xFFFFFFFF, $l25, $l25, 2229813655);
$t28 = __loadI32($l20 + 24);
$l11 = $t28;
$t29 = __loadI64($l20 + 32);
$l25 = $t29;
$t30 = __loadI64($l20 + 40);
__storeI64($l19 + 16, $t30);
__storeI64($l19 + 8, $l25);
__storeI32($l19 + 4, 0);
__storeI32($l19, $l11);
} while (false);
__storeI328((($l11 + $l21) & 0xFFFFFFFF), $l26);
$l24 = __add64($l24, -1);
$l21 = ($l21 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1737::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l14 + $l12, $l15, $l16, $l17, $l18, $l19);
$__bloodpdfEngineG0 = ($l20 + 48) & 0xFFFFFFFF;
}
}
