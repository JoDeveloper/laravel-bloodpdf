<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1034 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l4 = 0.0;
do {
if (($addr = $l0 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = ($l5 <= (0.001));
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = (($t4 + $t5) + $t6) + $t7;
$t8 = ($l1 > $l4);
if ($t8) { break 1; }
$t9 = ($l4 != $l4);
if ($t9) { break 1; }
do {
$t10 = ($l1 == $l4);
if ($t10) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F509::run(1, $l5 * $l1, $t11, $t12, $t13, $t14);
$s0 = $t15;
return $s0;
} while (false);
$l4 = 0.0;
do {
$t16 = (((int)(($l1 >= (0.0)))) === 0);
if ($t16) { break 1; }
$l4 = $l1;
$t17 = ($l1 != (0.0));
if ($t17) { break 1; }
$l4 = 0.0;
} while (false);
$l4 = $l5 * $l4;
} while (false);
return $l4;
}
}
