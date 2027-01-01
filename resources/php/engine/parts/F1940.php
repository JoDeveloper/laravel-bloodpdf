<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1940 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1794::run($l3, $l0, $l1, $l2, 0);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l1 !== 0));
}
}
