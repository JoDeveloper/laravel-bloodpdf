<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F161 {
public static function run($l0) {
$l1 = ($l0 + 4294955000) & 0xFFFFFFFF;
if ((($l1 > 12))) { goto B1; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 4437)) { goto B0; }
B1:
if ((((($l0 + 4294963648) & 0xFFFFFFFF) < 5))) { goto B0; }
if ((($l0 === 65288))) { goto B0; }
$s0 = 0;
return $s0;
B0:
return 1;
}
}
