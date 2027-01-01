<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2298 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 16) & 0xFFFFFFFF, 0, 128);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
F545::run($l3, $l1, $l4);
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = (($l5 & 255) !== 1);
if ($t2) { break 1; }
F291::run(($l3 + 16) & 0xFFFFFFFF, $l4, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l3 + 16) & 0xFFFFFFFF, 128);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
