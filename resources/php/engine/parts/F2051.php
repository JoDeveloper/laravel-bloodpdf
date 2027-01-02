<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2051 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l1 = 0;
$l2 = 0;
$l3 = $l0 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = $l2 & 65535;
if ((($l0 > 7))) { goto B6; }
$l1 = namespace\__add64($l1, ((($l3 >> ($l0 & 31)) & 1)));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B6:
return $l1 << (1 & 63);
}
}
