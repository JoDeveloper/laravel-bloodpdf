<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1977 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 68))) { goto B5; }
namespace\__storeI32((((($l1 + 12) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF), 4294967295);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
B5:
namespace\__fill($__bloodpdfEngineM, ($l0 + 160) & 0xFFFFFFFF, 0, 69);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 92);
namespace\__copy($__bloodpdfEngineM, ($l0 + 92) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF, 68);
}
}
