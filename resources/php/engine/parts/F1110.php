<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1110 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F1046::run($l1, $l0);
$l2 = 0;
do {
$t0 = __loadI64($l1);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 8);
$t3 = F1049::run((\unpack('e', \pack('q', $t2))[1]) * (255.0));
$l2 = (($t3 & 255) << (8 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}
}
