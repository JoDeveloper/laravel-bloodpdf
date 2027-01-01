<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1337 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t2 = !(($l8 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = F1316::run($l2);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t5 + ((($l8 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = F1303::run($l1, $l6);
$l0 = $t6;
do {
$t7 = ($l4 != (0.0));
if ($t7) { break 1; }
$t8 = (($l5 & 255) === 1);
if ($t8) { break 1; }
$t9 = $l0 & 1;
if ($t9) { break 1; }
$t10 = __loadI328U((($l1 + 785) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 1; }
F1338::run(($l7 + 78) & 0xFFFFFFFF, $l2);
if (($addr = $l7 + 78) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
if (($addr = $l7 + 79) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14 & 1;
if ($t15) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1339::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, 0, (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t17);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l1 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = !(($l9 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 4; }
if (($addr = $l1 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l9 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 5; }
if (($addr = $l1 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t26 = __loadF32((($t25 + $l0) & 0xFFFFFFFF));
if (($addr = $l1 + 1520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadF32((($t27 + $l0) & 0xFFFFFFFF));
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t30 = F1340::run($t26, $t28, $l3, $t29);
$l4 = $t30;
break 3;
} while (false);
F1317::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1))), $l0);
if (($addr = $l7 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t31;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t32;
F1341::run(($l7 + 24) & 0xFFFFFFFF, $l1, (($l9 === 0)) ? 1298688 : $l0, $l9);
do {
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 === 0);
if ($t34) { break 1; }
F85::run($l0);
} while (false);
if (($addr = $l7 + 40) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t38 = __loadI3216U((($l1 + 768) & 0xFFFFFFFF));
$t39 = F1340::run($t36, $t37, $l3, $t38);
$l4 = ($l4 * ((float)$t35)) + $t39;
break 2;
} while (false);
$t40 = F1184::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l4 = $t40;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(41682920, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(41682920, 80);
throw new \RuntimeException('wasm trap: unreachable');
}
}
