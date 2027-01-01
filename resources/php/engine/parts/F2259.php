<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2259 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI328($l0 + 864, (int)(($t0 !== 0)));
$l0 = ($l0 + 568) & 0xFFFFFFFF;
F2244::run($l0);
__copy($__bloodpdfEngineM, $l0, $l1, 48);
}
}
