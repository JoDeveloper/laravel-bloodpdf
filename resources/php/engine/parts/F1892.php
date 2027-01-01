<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1892 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1893::run($l5, $l0, $l1, $l2, $l3, $l4);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return (($l6 === 0)) ? (0.0) : $l4;
}
}
