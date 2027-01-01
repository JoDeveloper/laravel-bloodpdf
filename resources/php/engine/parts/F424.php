<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F424 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI64($l0 + 6408);
$t1 = ($t0 === 0);
if ($t1) { break 2; }
$t2 = ($l1 > 9999);
if ($t2) { break 2; }
F420::run($l0);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
