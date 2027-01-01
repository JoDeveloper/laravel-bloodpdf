<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F837 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l2 = ($l0 & 1) | (($l2 << (1 & 31)) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l0 = $l0 >> (1 & 31);
continue 1;
}
} while (false);
return $l2;
}
}
