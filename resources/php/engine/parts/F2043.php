<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2043 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1885::run(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
if (($addr = $l2 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t0;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (($l0 === 1)) ? $l3 : $l1;
}
}
