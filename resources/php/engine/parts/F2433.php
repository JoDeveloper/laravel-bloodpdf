<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2433 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F508::run($l4, $l0, $l1);
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$l3 = \unpack('e', \pack('q', $l5))[1];
$t3 = ($l2 > $l3);
if ($t3) { break 1; }
$t4 = ($l3 != $l3);
if ($t4) { break 1; }
$t5 = ($l2 != $l3);
if ($t5) { break 2; }
$l3 = \unpack('e', \pack('q', ($l5 & (\unpack('q', \pack('e', $l2))[1]))))[1];
break 2;
} while (false);
$l3 = $l2;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l3;
}
}
