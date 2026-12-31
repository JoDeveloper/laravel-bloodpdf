<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F217 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F215::run($l5, $l0, $l2, $l3, $l4);
do {
do {
$t0 = __loadI64($l5);
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
$t2 = __loadF64($l0 + 24);
$l1 = $t2 + $l1;
break 2;
} while (false);
$t3 = __loadI64($l5 + 8);
$l1 = \unpack('e', \pack('q', $t3))[1];
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l1;
}
}
