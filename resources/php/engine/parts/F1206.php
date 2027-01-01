<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1206 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l12 = 0.0;
$l13 = 0;
do {
$t2 = $l9 & 1;
if ($t2) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t3 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F508::run(($l11 + 8) & 0xFFFFFFFF, ($l9 + 1448) & 0xFFFFFFFF, $l7);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
F142::run(($l11 + 192) & 0xFFFFFFFF, $l9, $l7);
F143::run(($l11 + 160) & 0xFFFFFFFF, $l9);
F507::run(($l11 + 128) & 0xFFFFFFFF, $l9, $l7);
$l12 = 0.0;
do {
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t8;
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t9;
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t10;
if (($addr = $l11 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t11;
$l18 = (($l14 + $l15) + $l16) + $l17;
$l19 = (($l7 - $t6) - $t7) - $l18;
$t12 = (((int)(($l19 >= (0.0)))) === 0);
if ($t12) { break 1; }
$l12 = $l19;
$t13 = ($l19 != (0.0));
if ($t13) { break 1; }
$l12 = 0.0;
} while (false);
$t14 = F510::run($l9, $l12, $l7, $l15, $l14, $l17, $l16);
$l12 = $l18 + $t14;
$l13 = 1;
} while (false);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = !(($l4 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t16) { break 2; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI32((((($t17 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1114::run(($l11 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $t18, $l5, $l7, $l8, $l6, $l13, $l12, 0, 0.0);
do {
$t19 = $l10 & 1;
if ($t19) { break 1; }
__storeI328($l11 + 126, 2);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l11 + 24) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l11 + 224) & 0xFFFFFFFF;
return;
} while (false);
F48::run(908251414, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(908251414, 64);
throw new \RuntimeException('wasm trap: unreachable');
}
}
