<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2406 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
do {
$t0 = ($l0 > 3);
if ($t0) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$l1 = __clz32($l0);
$l2 = (30 - $l1) & 0xFFFFFFFF;
return ($l2 << (32 & 63)) | ((((($l0 >> ($l2 & 31)) & 1) | (($l1 << (1 & 31)) & 0xFFFFFFFF)) ^ 62));
}
}
