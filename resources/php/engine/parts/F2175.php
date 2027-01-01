<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2175 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F888::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l2 = 0;
do {
if (($addr = $l1 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
do {
if (($addr = $l1 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$l3 = (__fdiv($l3, (100.0))) * (255.0);
} while (false);
$t5 = F1676::run($l3);
$l2 = (($t5 & 255) << (8 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
