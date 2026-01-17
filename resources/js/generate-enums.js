import fs from "fs";
import path from "path";

const __dirname = path.dirname(new URL(import.meta.url).pathname);

// Read the input file
const inputFilePath = path.resolve(__dirname, "./types/generated.d.ts");
const outputFilePath = path.resolve(__dirname, "./enums.ts");

// Read the content of the input file
const content = fs.readFileSync(inputFilePath, "utf-8");

// Extract enums dynamically
const enumRegex = /export enum (\w+) \{([^}]+)\}/g;
let match;
const output = {};

while ((match = enumRegex.exec(content)) !== null) {
    const enumName = match[1];
    const enumBody = match[2].trim();
    const enumEntries = enumBody.split(",").map((entry) => entry.trim());

    output[enumName] = {};
    enumEntries.forEach((entry) => {
        const [key, value] = entry
            .split("=")
            .map((e) => e.trim().replace(/['"]/g, ""));
        output[enumName][key] = value;
    });
}

// Construct the output string manually
const outputLines = ["export default {"];

for (const [enumName, enumEntries] of Object.entries(output)) {
    outputLines.push(`    ${enumName}: {`);
    for (const [key, value] of Object.entries(enumEntries)) {
        outputLines.push(`        ${key}: "${value}",`);
    }
    outputLines.push("    },");
}

outputLines.push("};");

// Write the output to the file
fs.writeFileSync(outputFilePath, outputLines.join("\n"), "utf-8");

console.log(`Conversion complete. Output written to ${outputFilePath}`);
