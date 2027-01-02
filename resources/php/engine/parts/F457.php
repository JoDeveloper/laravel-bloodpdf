<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F457 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l0 + 2944)) === 0))) { goto B4; }
if (((namespace\__loadI328U($l0 + 3495)) & 1)) { goto B4; }
if ((($l1 > 9999))) { goto B4; }
F453::run($l0);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B4:
}
}
