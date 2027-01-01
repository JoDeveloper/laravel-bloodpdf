<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F104 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
return (int)(($t0 === $t1));
}
}
