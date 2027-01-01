<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2406 {
public static function run($l0, $l1, $l2) {
do {
$t0 = F1045::run($l2);
$l2 = $t0;
$t1 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= __s32(4294967295));
if ($t1) { break 1; }
F1046::run($l0, $l1, $l2);
} while (false);
}
}
