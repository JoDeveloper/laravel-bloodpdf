<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2050 {
public static function run($l0) {
if (((((int)(($l0 < (72.0)))) === 0))) { goto B1; }
$l0 = namespace\__fdiv($l0, (0.24));
goto B0;
B1:
$l0 = (namespace\__f32((namespace\__f32($l0)) * (4.166666507720947)));
B0:
return (\floor(($l0 + (0.5)))) * (0.24);
}
}
