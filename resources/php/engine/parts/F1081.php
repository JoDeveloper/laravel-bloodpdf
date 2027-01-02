<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1081 {
public static function run($l0) {
$l1 = namespace\__fdiv(((float)($l0 & 255)), (255.0));
if (((((int)(($l1 <= (0.04045)))) === 0))) { goto B0; }
$s0 = namespace\__fdiv($l1, (12.92));
return $s0;
B0:
return (F532::run(namespace\__fdiv(($l1 + (0.055)), (1.055)), 2.4));
}
}
