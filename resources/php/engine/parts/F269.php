<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F269 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
$l2 = 0;
$l3 = $l0 & 65535;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = $l2 & 65535;
$t0 = ($l0 > 7);
if ($t0) { break 2; }
$l1 = __add64($l1, ((($l3 >> ($l0 & 31)) & 1)));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l1 << (1 & 63);
}
}
