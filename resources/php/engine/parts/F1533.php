<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1533 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F1633::run(($l12 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, ($l3 + 1520) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11);
do {
do {
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
$l14 = \unpack('e', \pack('q', $l13))[1];
$t3 = ($l4 < $l14);
if ($t3) { break 1; }
$t4 = ($l14 != $l14);
if ($t4) { break 1; }
$t5 = ($l4 != $l14);
if ($t5) { break 2; }
$l14 = \unpack('e', \pack('q', ($l13 | (\unpack('q', \pack('e', $l4))[1]))))[1];
break 2;
} while (false);
$l14 = $l4;
} while (false);
F1633::run($l12, $l0, $l1, $l2, $l3, ($l3 + 1496) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11);
do {
do {
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
$l11 = \unpack('e', \pack('q', $l13))[1];
$t9 = ($l14 > $l11);
if ($t9) { break 1; }
$t10 = ($l11 != $l11);
if ($t10) { break 1; }
$t11 = ($l14 != $l11);
if ($t11) { break 2; }
$l11 = \unpack('e', \pack('q', ($l13 & (\unpack('q', \pack('e', $l14))[1]))))[1];
break 2;
} while (false);
$l11 = $l14;
} while (false);
$l14 = 0.0;
do {
$t12 = (((int)(($l11 >= (0.0)))) === 0);
if ($t12) { break 1; }
$l14 = $l11;
$t13 = ($l11 != (0.0));
if ($t13) { break 1; }
$l14 = 0.0;
} while (false);
$__bloodpdfEngineG0 = ($l12 + 32) & 0xFFFFFFFF;
return $l14;
}
}
