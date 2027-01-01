<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2597 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2598::run($l2, $l0, $l1);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return (int)(($l1 === 0));
}
}
