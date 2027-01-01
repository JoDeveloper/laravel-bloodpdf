<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F845 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI648U($l1 + 16);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2 = F844::run(__mul64(($l0 ^ $t0), 1099511628211), $t1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = F844::run($t2, $t3);
return $t4;
}
}
