<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1742 {
public static function run($l0, $l1) {
do {
$t0 = ($l1 <= 65535);
if ($t0) { break 1; }
F1591::run($l0, (((($l1 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF);
$l1 = ($l1 & 1023) | 4294958080;
} while (false);
F1591::run($l0, $l1);
}
}
