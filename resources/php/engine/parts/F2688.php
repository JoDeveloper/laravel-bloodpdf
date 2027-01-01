<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2688 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 1;
do {
$l3 = $l0 & 255;
$t0 = ($l3 === 44);
if ($t0) { break 1; }
$t1 = ($l3 === ($l1 & 255));
if ($t1) { break 1; }
$l2 = ((int)((($l0 & 255) < 33))) & (((__shru64(4294977024, ($l0 & 255))) & 0xFFFFFFFF));
} while (false);
return $l2;
}
}
