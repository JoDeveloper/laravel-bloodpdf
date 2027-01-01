<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F802 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = __loadI64((($l0 + 88) & 0xFFFFFFFF));
$t2 = F530::run($l0, $t0, $t1, $l1);
return (int)(($t2 !== -1));
}
}
