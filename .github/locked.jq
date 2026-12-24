def spdx:
  "(Unlicense|WTFPL|proprietary|0BSD|ISC|MIT|MIT-0|Zlib|[A-Z][A-Za-z]*(-[A-Za-z]+)*-[0-9][0-9.]*[+]?(-[A-Za-z0-9]+)*)" as $id
  | test("^[(]*\($id)[)]*( (AND|OR|WITH) [(]*(\($id)|[A-Za-z]+-exception)[)]*)*$");
{components: [
  .dependencies | to_entries[]
  | {
      name: .key,
      version: .value.version,
      purl: .key,
      licenses: [
        .value.license
        | select(. != [])
        | map(gsub(" (?<word>and|or) "; " \(.word | ascii_upcase) ")) | join(" OR ")
        | if spdx then {expression: .} else {license: {name: .}} end
      ]
    }
]}
