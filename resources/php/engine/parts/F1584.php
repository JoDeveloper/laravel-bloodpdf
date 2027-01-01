<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1584 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F508::run(($l7 + 16) & 0xFFFFFFFF, $l0, $l3);
F508::run($l7, $l2, $l3);
$l8 = ($l6 & 1) ? (0.0) : $l5;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($t1 === 1)) ? ($l8 + $t0) : $l4;
do {
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $l8 + (\unpack('e', \pack('q', $t4))[1]);
$t5 = ($l4 < $l9);
if ($t5) { break 1; }
$t6 = ($l9 != $l9);
if ($t6) { break 1; }
do {
$t7 = ($l4 == $l9);
if ($t7) { break 1; }
$l4 = $l9;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
do {
$t8 = F252::run($l1, $l3);
$l3 = $l8 + $t8;
$t9 = ($l3 > $l4);
if ($t9) { break 1; }
$t10 = ($l4 != $l4);
if ($t10) { break 1; }
do {
$t11 = ($l3 == $l4);
if ($t11) { break 1; }
$l3 = $l4;
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
do {
$t12 = ($l5 > $l3);
if ($t12) { break 1; }
$t13 = ($l3 != $l3);
if ($t13) { break 1; }
do {
$t14 = ($l5 == $l3);
if ($t14) { break 1; }
$l5 = $l3;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l5;
}
}
