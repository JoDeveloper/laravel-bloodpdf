<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1770 {
public static function run($l0) {
$l1 = 0;
if (((($l0 & 4294967040) !== 1536))) { goto B4; }
$l1 = (namespace\__loadI328U((($l0 + 1238617) & 0xFFFFFFFF))) & 7;
if ((($l1 > 4))) { goto B7; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 22)) { goto B3; }
B7:
$s0 = (((($l0 + 4294965760) & 0xFFFFFFFF) === 64)) ? 3 : 0;
return $s0;
B4:
$l1 = 3;
if ((($l0 === 8205))) { goto B3; }
if ((((($l0 + 4294959093) & 0xFFFFFFFF) < 2))) { goto B2; }
$l1 = 4;
if (((F80::run($l0)) & 1)) { goto B3; }
if (((F82::run($l0)) & 1)) { goto B3; }
if ((((($l0 + 4294965504) & 0xFFFFFFFF) > 79))) { goto B30; }
if ((($l0 === 1807))) { goto B3; }
if ((($l0 < 1808))) { goto B2; }
$l1 = 0;
if ((((($l0 + 4294965456) & 0xFFFFFFFF) < 29))) { goto B3; }
$s0 = (($l0 === 1869)) ? 1 : ((($l0 === 1839)) ? 1 : ((($l0 === 1836)) ? 1 : (((($l0 & 1917) === 1832)) ? 1 : ((($l0 === 1822)) ? 1 : ((($l0 === 1817)) ? 1 : (((($l0 & 1911) === 1808)) ? 1 : ((((($l0 + 4294965483) & 0xFFFFFFFF) < 3)) ? 1 : 2)))))));
return $s0;
B30:
if ((((($l0 + 4294965424) & 0xFFFFFFFF) > 47))) { goto B43; }
$s0 = (((($l0 + 4294965415) & 0xFFFFFFFF) < 3)) ? 1 : (((($l0 & 1918) === 1912)) ? 1 : ((($l0 === 1908)) ? 1 : ((((($l0 + 4294965397) & 0xFFFFFFFF) < 2)) ? 1 : (((($l0 & 1917) === 1905)) ? 1 : 2))));
return $s0;
B43:
if ((((($l0 + 4294965152) & 0xFFFFFFFF) > 10))) { goto B49; }
if ((($l0 === 2145))) { goto B2; }
$l1 = 0;
if ((($l0 === 2150))) { goto B3; }
$s0 = (($l0 === 2151)) ? 1 : ((((($l0 + 4294965143) & 0xFFFFFFFF) < 2)) ? 1 : 2);
return $s0;
B49:
if ((($l0 === 2221))) { goto B2; }
$l1 = 0;
if ((((($l0 + 4294965047) & 0xFFFFFFFF) < 4294967255))) { goto B3; }
$l1 = (($l0 === 2233)) ? 1 : ((((($l0 + 4294965071) & 0xFFFFFFFF) < 2)) ? 1 : (((($l0 & 2302) === 2218)) ? 1 : (((($l0 & 2301) === 2220)) ? 1 : 2)));
B3:
$s0 = $l1;
return $s0;
B2:
return 0;
}
}
