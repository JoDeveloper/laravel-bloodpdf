<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2546 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI64($l0 + 472);
$t1 = ($t0 === 0);
if ($t1) { break 2; }
F2543::run($l0);
continue 1;
}
} while (false);
}
}
