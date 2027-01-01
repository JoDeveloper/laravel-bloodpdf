<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1920 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l3 === 0);
if ($t0) { break 2; }
$t1 = F2413::run($l0, $l1, $l2);
$l4 = $t1 | (($l4 << (1 & 31)) & 0xFFFFFFFF);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l4;
}
}
