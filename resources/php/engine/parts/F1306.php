<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1306 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = F275::run($l0, $l1);
if (($addr = $l0 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
return __fdiv(($l2 * ((float)($t0 & 65535))), ((float)$t1));
}
}
