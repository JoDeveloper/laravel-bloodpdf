<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1047 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F1048::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l2 = 0;
do {
$t0 = __loadI328U($l1 + 8);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 16);
$l3 = $t2;
do {
$t3 = __loadI328U($l1 + 24);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$l3 = (__fdiv($l3, (100.0))) * (255.0);
} while (false);
$t5 = F1049::run($l3);
$l2 = (($t5 & 255) << (8 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
