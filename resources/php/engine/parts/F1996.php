<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1996 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l2;
do {
$t0 = ($l2 < $l3);
if ($t0) { break 1; }
$l5 = $l2;
$t1 = ($l3 != $l3);
if ($t1) { break 1; }
$l5 = $l3;
$t2 = ($l2 != $l3);
if ($t2) { break 1; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
$l6 = $l1;
do {
$t3 = ($l1 < $l5);
if ($t3) { break 1; }
$l6 = $l1;
$t4 = ($l5 != $l5);
if ($t4) { break 1; }
do {
$t5 = ($l1 == $l5);
if ($t5) { break 1; }
$l6 = $l5;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
$l5 = $l2;
do {
$t6 = ($l2 > $l3);
if ($t6) { break 1; }
$l5 = $l2;
$t7 = ($l3 != $l3);
if ($t7) { break 1; }
$l5 = $l3;
$t8 = ($l2 != $l3);
if ($t8) { break 1; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
$l7 = $l1;
do {
$t9 = ($l1 > $l5);
if ($t9) { break 1; }
$l7 = $l1;
$t10 = ($l5 != $l5);
if ($t10) { break 1; }
do {
$t11 = ($l1 == $l5);
if ($t11) { break 1; }
$l7 = $l5;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
F1993::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
__storeF64($l0 + 16, (1.0) - $l7);
__storeF64($l0 + 8, $l6);
__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
