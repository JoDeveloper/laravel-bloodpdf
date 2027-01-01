<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2230 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 1.0;
$l6 = 1.0;
$l1 = $l1 + (-0.75);
if ((($l1 < (1.0)))) { goto B2; }
$l6 = 1.0;
if ((($l1 != $l1))) { goto B2; }
$l6 = $l1;
if ((($l1 != (1.0)))) { goto B2; }
$l6 = 1.0;
B2:
$l1 = $l2 + (-0.75);
if ((($l1 < (1.0)))) { goto B14; }
if ((($l1 != $l1))) { goto B14; }
$l5 = $l1;
if ((($l1 != (1.0)))) { goto B14; }
$l5 = 1.0;
B14:
F1396::run($l0, 0.375, 0.375, $l6, $l5, 1.5, 4294967295);
F921::run($l0, 0.375, 0.375, $l6, $l5, 1.5, $l3, $l4);
}
}
