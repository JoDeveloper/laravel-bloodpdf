<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F572 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = F624::run($l0, $t0);
return $t1;
}
}
