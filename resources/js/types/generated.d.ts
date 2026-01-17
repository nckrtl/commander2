declare namespace App.Data {
export type DataProviderCredentialData = {
name: string;
credentials?: Array<any>;
data_provider_id: number;
team_id: number;
dataProvider?: App.Data.DataProviderData | null;
team?: any | null;
id?: number | null;
};
export type DataProviderData = {
name: string;
category?: string;
icon: string;
base_url: string;
credentials_config?: Array<any>;
endpoints?: any | Array<any>;
id?: number | null;
};
export type DataProviderEndpointConfigData = {
};
export type DataProviderEndpointData = {
name: string;
type: App.Enums.RequestType;
endpoint: string;
config: Array<any>;
data_provider_id: number;
dataProvider?: any | null;
team?: any | null;
team_id: number | null;
id?: number | null;
};
export type DataProviderEndpointParameterData = {
label: string;
key: string;
parameterType: App.Enums.UrlParameterType;
valueType: App.Enums.UrlParameterValueType;
required: boolean;
options: Array<any> | null;
format: App.Enums.UrlParameterValueFormat | null;
};
export type DataProviderHeaderData = {
label: string;
key: string;
prefix: string;
};
export type EndpointParametersData = {
url: Array<any>;
};
export type NumberPropertyData = {
};
export type PropertyConfigData = {
key: string;
type: App.Enums.ResourcePropertyType;
source: App.Data.PropertySourceData;
};
export type PropertyDiplayOptionsData = {
prefix: string | null;
suffix: string | null;
};
export type PropertySourceData = {
type: App.Enums.PropertySourceType;
source: App.Data.SourceConfigData | null;
};
export type RelationshipData = {
id: string;
label: string;
type: string;
};
export type ResourceData = {
name: string;
properties: any;
id?: number | null;
resource_template_id: number | null;
resourceTemplate?: any | null;
};
export type ResourcePropertyData = {
label: string;
key: string;
type: App.Enums.ResourcePropertyType;
resource_id: number;
resource?: any | null;
parent_id: number | null;
config: App.Data.ResourcePropertyDataProviderConfigData | null;
data_provider_credential_id: number | null;
data_provider_endpoint_id: number | null;
open?: boolean;
id?: string | number | null;
properties?: Array<any> | null;
value?: Array<any> | string | number | null;
resource_template_property_id: number | null;
resourceTemplateProperty?: any | null;
};
export type ResourcePropertyDataProviderConfigData = {
dataKey: string | null;
urlParameters: Array<any> | null;
value: any;
};
export type ResourcePropertyTypeData = {
type: string;
label: string;
};
export type ResourceTemplateData = {
name: string;
plural_name: string;
team_id: number;
properties: any;
team?: any | null;
id?: number | null;
};
export type ResourceTemplatePropertyData = {
label: string;
key: string;
type: App.Enums.ResourcePropertyType;
resource_template_id: number;
resourceTemplate?: any | null;
parent_id: number | null;
config: App.Data.ResourcePropertyDataProviderConfigData | null;
data_provider_credential_id: number | null;
data_provider_endpoint_id: number | null;
open?: boolean;
id?: string | number | null;
properties?: Array<any> | null;
value?: Array<any> | string | number | null;
};
export type ServerData = {
cpus: number | null;
cpu_usage: number | null;
ram: number | null;
ram_usage: number | null;
disk: number | null;
disk_usage: number | null;
os: App.Data.ServerOsData | null;
timezone: string | null;
status: App.Enums.ServerStatus | null;
network: App.Data.ServerNetworkData;
up_since: any | null;
location: App.Data.ServerLocationData;
provider: any | null;
manager: any | null;
};
export type ServerLocationData = {
country: string | null;
dataCenterName: string | null;
};
export type ServerManagerData = {
};
export type ServerNetworkData = {
ipv4: string | null;
ipv6: string | null;
rules: Array<any> | null;
usage: number | null;
};
export type ServerNetworkRuleData = {
protocol: App.Enums.NetworkProtocol;
port: number;
allow: boolean;
};
export type ServerOsData = {
name: string | null;
version: string | null;
};
export type SiteHealthData = {
database: boolean | null;
environment: string | null;
debugMode: string | null;
horizon: boolean | null;
redis: boolean | null;
diskSpace: number | null;
brokenLinks: number | null;
};
export type SourceConfigData = {
};
export type SourceDataProviderData = {
resource_credential_id: number;
endpoint: string;
dataKey: string;
valueModifiers: Array<any> | null;
};
export type StringPropertyData = {
};
export type TextConfigData = {
displayOptions: App.Data.PropertyDiplayOptionsData;
key: string;
type: App.Enums.ResourcePropertyType;
source: App.Data.PropertySourceData;
};
export type UrlParameterOptionData = {
value: string;
label: string;
};
export type UserData = {
name: string;
email: string;
current_team_id: number;
currentTeam?: any | null;
id?: number | null;
password?: string | null;
};
export type WebsiteData = {
url: string;
status: App.Enums.WebsiteStatus;
domainProvider: string | null;
dnsProvider: string | null;
githubRepository: string | null;
health: App.Data.SiteHealthData | null;
users: number | null;
visitors: number | null;
emails_sent: number | null;
open_pull_requests: number | null;
open_issues: number | null;
jobs_in_queue: number | null;
errors_past_24_hours: number | null;
uptime: number | null;
response_time: number;
};
}
declare namespace App.Enums {
export enum DataResourceType { 'SERVER' = 'server', 'WEBSITE' = 'website' };
export enum Input { 'TEXT' = 'text', 'NUMBER' = 'number', 'SELECT' = 'select', 'RANGE' = 'range', 'CHECKBOX' = 'checkbox' };
export enum NetworkProtocol { 'TCP' = 'tcp', 'UDP' = 'udp' };
export enum PropertySourceType { 'MANUAL' = 'manual', 'DATA_PROVIDER' = 'data_provider' };
export enum RequestType { 'GET' = 'GET', 'POST' = 'POST', 'PUT' = 'PUT', 'PATCH' = 'PATCH', 'DELETE' = 'DELETE' };
export enum ResourcePropertyType { 'TEXT' = 'text', 'NUMBER' = 'number', 'BOOLEAN' = 'boolean', 'GROUP' = 'group', 'RELATIONSHIP' = 'relationship' };
export enum ServerStatus { 'RUNNING' = 'running', 'STOPPED' = 'stopped', 'MAINTENANCE' = 'maintenance', 'PROVISIONING' = 'provisioning' };
export enum UrlParameterType { 'URL' = 'url', 'QUERY' = 'query' };
export enum UrlParameterValueFormat { 'ISO8601' = 'iso8601' };
export enum UrlParameterValueType { 'TEXT' = 'text', 'NUMBER' = 'number', 'DATETIME' = 'datetime' };
export enum WebsiteStatus { 'ONLINE' = 'online', 'OFFLINE' = 'offline' };
}
