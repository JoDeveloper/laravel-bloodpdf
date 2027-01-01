<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1958 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B3; }
$l4 = (F2423::run($l0, $l1, $l2)) | (($l4 << (1 & 31)) & 0xFFFFFFFF);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
B3:
return $l4;
}
}
