<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1113 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F508::run(($l7 + 16) & 0xFFFFFFFF, ($l0 + 1568) & 0xFFFFFFFF, $l2);
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = F1188::run($t2, \unpack('e', \pack('q', $t3))[1], $l3, $l4, $l5, $l6);
$l8 = $t4;
$t5 = ($l1 < $l8);
if ($t5) { break 1; }
$t6 = ($l8 != $l8);
if ($t6) { break 1; }
do {
$t7 = ($l1 == $l8);
if ($t7) { break 1; }
$l1 = $l8;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
F508::run($l7, ($l0 + 1544) & 0xFFFFFFFF, $l2);
do {
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = F1188::run($t10, \unpack('e', \pack('q', $t11))[1], $l3, $l4, $l5, $l6);
$l2 = $t12;
$t13 = ($l1 > $l2);
if ($t13) { break 1; }
$t14 = ($l2 != $l2);
if ($t14) { break 1; }
do {
$t15 = ($l1 == $l2);
if ($t15) { break 1; }
$l1 = $l2;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
$l2 = 0.0;
do {
$t16 = (((int)(($l1 >= (0.0)))) === 0);
if ($t16) { break 1; }
$l2 = $l1;
$t17 = ($l1 != (0.0));
if ($t17) { break 1; }
$l2 = 0.0;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l2;
}
}
