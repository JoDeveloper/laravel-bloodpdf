<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1316 {
public static function run($l0, $l1, $l2) {
$l2 = (F1005::run($l0, $l1, $l2));
if (($l2)) { goto B1; }
$s0 = 0.0;
return $s0;
B1:
$t2 = namespace\__loadI3216U($l0 + 768);
return namespace\__fdiv((((float)($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)) * (1000.0)), ((float)$t2));
}
}
