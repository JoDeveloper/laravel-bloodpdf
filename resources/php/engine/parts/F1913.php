<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1913 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 68);
if ($t0) { break 2; }
__storeI32((((($l1 + 12) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF), 4294967295);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, ($l0 + 160) & 0xFFFFFFFF, 0, 69);
__fill($__bloodpdfEngineM, $l0, 0, 92);
__copy($__bloodpdfEngineM, ($l0 + 92) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF, 68);
}
}
