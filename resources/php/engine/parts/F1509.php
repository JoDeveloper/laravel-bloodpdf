<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1509 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l3 = $l3 & 255;
if ((($l3 === 255))) { goto B1; }
$l4 = namespace\__fdiv(((float)$l3), (255.0));
$t1 = F932::run($l0, $l1, $l4, $l4);
F1501::run($l2, $t1);
B1:
}
}
