<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F421 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l0 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 2; }
$t2 = ($l1 > 9999);
if ($t2) { break 2; }
F417::run($l0);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
