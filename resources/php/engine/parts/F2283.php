<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2283 {
public static function run($l0) {
$l1 = 1;
if (((F1825::run($l0)) & 1)) { goto B1; }
$l1 = 0;
$l0 = ($l0 + 4294967251) & 0xFFFFFFFF;
if (((($l0 & 255) > 50))) { goto B1; }
$l1 = ((namespace\__shru64(1125899906850817, ($l0 & 255))) & 0xFFFFFFFF);
B1:
return $l1;
}
}
