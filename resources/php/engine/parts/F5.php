<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F5 {
public static function run($l0) {
$l1 = 0;
do {
$t0 = ($l0 >= 512);
if ($t0) { break 1; }
$s0 = $l0 >> (4 & 31);
return $s0;
} while (false);
$l1 = __clz32($l0);
return ((((($l0 >> (((27 - $l1) & 0xFFFFFFFF) & 31)) & 15) - (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 384) & 0xFFFFFFFF;
}
}
