<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2298 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 16) & 0xFFFFFFFF, 0, 128);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l4))) { goto B8; }
F545::run($l3, $l1, $l4);
$l5 = (namespace\__loadI64($l3));
if (((($l5 & 255) !== 1))) { goto B14; }
F291::run(($l3 + 16) & 0xFFFFFFFF, $l4, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
B14:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B8:
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 16) & 0xFFFFFFFF, 128);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
